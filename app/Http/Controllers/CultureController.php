<?php

namespace App\Http\Controllers;

use App\Helpers\BoyerMoore;
use Illuminate\Http\Request;
use EasyRdf\Sparql\Client as SparqlClient; // Beri alias
use GuzzleHttp\Client as GuzzleClient;     // Beri alias
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;


class CultureController extends Controller
{
    public function sparqlQuery($query)
    {
        $client = new GuzzleClient();
        // Sesuaikan URL endpoint Jena Fuseki Anda
        $endpoint = 'http://localhost:3030/nama_dataset_anda/query'; 

        try {
            $response = $client->request('POST', $endpoint, [
                'form_params' => [
                    'query' => $query,
                ],
                'headers' => [
                    'Accept' => 'application/sparql-results+json',
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            return $data['results']['bindings'] ?? [];
        } catch (\Exception $e) {
            return []; // Kembalikan array kosong jika gagal
        }
    }
    private $sparql;

    public function __construct()
    {
        // Tetapkan endpoint Fuseki Anda
        $this->sparql = new  SparqlClient(env('FUSEKI_ENDPOINT', 'http://localhost:3030/ceraken_db/query'));
    }

    public function index()
{
    // PERBAIKAN: Menambahkan ?gambarKategori pada SELECT dan klausa OPTIONAL di dalam WHERE
    $query = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        
        SELECT DISTINCT ?kategori ?gambarKategori
        WHERE {
            # 1. Mencari semua class yang punya parent bernama 'kebudayaan'
            ?kategori rdfs:subClassOf ?parent .
            FILTER (REGEX(STR(?parent), 'kebudayaan$', 'i')) 
            
            # 2. PERBAIKAN: Ambil properti gambar jika ada di Jena Fuseki
            OPTIONAL { 
                ?kategori c:gambarKategori ?gambarKategori . 
            }
        }
    ";

    try {
        $results = $this->sparql->query($query);
        return view('kebudayaan.index', ['categories' => $results]);
    } catch (\Exception $e) {
        return "Gagal Terhubung: " . $e->getMessage();
    }
}
    public function showCategory($category)
{
    // Query untuk mengambil individu berdasarkan class/kategori
    // menggunakan REGEX 
    $query = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        
        SELECT ?individu ?nama
        WHERE {
            ?individu rdf:type ?class .
            OPTIONAL { ?individu <http://www.semanticweb.org/dayua/ontologies/2026/1/namaKebudayaan> ?nama }
            
            # Filter agar hanya mengambil individu dari class yang dipilih
            FILTER (REGEX(STR(?class), '$category$', 'i'))
        }
    ";

    try {
        $results = $this->sparql->query($query);
        return view('kebudayaan.show', [
            'individuals' => $results,
            'categoryName' => ucwords(str_replace('_', ' ', $category))
        ]);
    } catch (\Exception $e) {
        return "Gagal mengambil data individu: " . $e->getMessage();
    }
}

// 1. Tampilan List Kategori untuk Admin
public function adminIndex()
{
    $query = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        SELECT DISTINCT ?kategori
        WHERE {
            ?kategori rdfs:subClassOf ?parent .
            # Mencari parent yang mengandung kata 'kebudayaan' tanpa peduli prefixnya
            FILTER (REGEX(STR(?parent), 'kebudayaan$', 'i'))
        }
    ";

    try {
        $results = $this->sparql->query($query);
        // sesuikan path view  dengan lokasi file blade admin 
        return view('admin.kategori.index', ['categories' => $results]);
    } catch (\Exception $e) {
        return "Gagal memuat data admin: " . $e->getMessage();
    }
}

// 2. Simpan Kategori Baru (Create)
public function storeKategori(Request $request)
{
    // 1. Validasi input nama dan file gambar
    $request->validate([
        'nama' => 'required|string|max:255',
        'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048' // Batas maksimal 2MB
    ]);

    // 2. Bersihkan nama untuk kebutuhan URI ontologi (Spasi -> Underscore)
    $namaKategori = str_replace(' ', '_', trim($request->nama));
    $namaKategori = ucfirst($namaKategori); // Menjaga standarisasi kapital di awal nama kelas

    $pathGambar = 'img/kategori/default.png'; // Fallback / cadangan jika upload gagal

    // 3. Proses Upload File Gambar ke Direktori Public Lokal
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        
        // Membuat nama file unik agar tidak saling menimpa
        $namaFile = time() . '_kategori_' . strtolower($namaKategori) . '.' . $file->getClientOriginalExtension();
        
        // Pindahkan file ke folder: public/img/kategori/
        $file->move(public_path('img/kategori'), $namaFile);
        
        // Path inilah yang akan dicatat ke Jena Fuseki
        $pathGambar = 'img/kategori/' . $namaFile;
    }

    // 4. Susun Query SPARQL dengan menyisipkan properti gambarKategori
    // Sesuai dengan namespace asli Anda di query lama
    $updateQuery = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        
        INSERT DATA { 
            c:{$namaKategori} rdfs:subClassOf c:kebudayaan . 
            
            # Triple tambahan untuk merekam path gambar kategori Anda
            c:{$namaKategori} c:gambarKategori '{$pathGambar}' .
        }
    ";
    
    try {
        // 5. Eksekusi query menggunakan client SPARQL Update Fuseki
        $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT', 'http://localhost:3030/ceraken_db/update'));
        $updateClient->update($updateQuery);

        return redirect()->back()->with('success', 'Kategori baru dan gambar berhasil ditambahkan ke Jena Fuseki!');
    } catch (\Exception $e) {
        // ANTISIPASI: Jika transaksi ke Fuseki gagal, hapus gambar yang terlanjur ter-upload agar storage tidak penuh sampah
        if (file_exists(public_path($pathGambar)) && $pathGambar !== 'img/kategori/default.png') {
            unlink(public_path($pathGambar));
        }

        return redirect()->back()->with('error', 'Gagal menyimpan ke Fuseki: ' . $e->getMessage());
    }
}


// 3. Hapus Kategori (Delete)
public function destroyKategori($uri)
{
    $decodedUri = base64_decode($uri); // Gunakan base64 agar URI aman di URL
    $deleteQuery = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        DELETE WHERE { <$decodedUri> rdfs:subClassOf ?parent . }
    ";

    $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT', 'http://localhost:3030/ceraken_db/update'));
    $updateClient->update($deleteQuery);

    return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
}
// 4. update Kategori
    public function updateKategori(Request $request, $uri)
{
    // 1. Tambahkan validasi gambar (nullable karena sifatnya opsional saat edit)
    $request->validate([
        'nama' => 'required|string|max:255',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Batas maksimal 2MB
    ]);

    // Decode URI lama dari parameter rute Laravel
    $oldUri = base64_decode($uri);
    
    // 2. Bersihkan input text dari form modal
    $inputName = trim($request->nama);
    $newName = str_replace(' ', '_', $inputName);
    
    // Pembersih sisa huruf 'H' jika terdeteksi sisa data lama (seperti HNews)
    if (strpos($newName, 'Hh') === 0) {
        $newName = substr($newName, 2);
    } elseif (strpos($newName, 'H') === 0 && strtolower($inputName[0]) !== 'h') {
        $newName = substr($newName, 1);
    }
    
    // Pastikan format huruf pertama tetap kapital (CamelCase)
    $newName = ucfirst($newName);

    // Ekstrak Namespace dengan aman khusus untuk URI berbasis Slash (Tanpa Pagar)
    if (strpos($oldUri, '#') !== false) {
        $namespace = substr($oldUri, 0, strpos($oldUri, '#') + 1);
    } else {
        $namespace = substr($oldUri, 0, strrpos($oldUri, '/') + 1);
    }
    
    $newUri = $namespace . $newName;

    // --- LOGIKA AMBIL & UPDATE GAMBAR ---
    
    // Ambil path gambar lama dari Fuseki terlebih dahulu
    $selectClient = new \EasyRdf\Sparql\Client(env('FUSEKI_SELECT_ENDPOINT', 'http://localhost:3030/ceraken_db/query'));
    $cekGambarQuery = "
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        SELECT ?gambar WHERE { <{$oldUri}> c:gambarKategori ?gambar . }
    ";
    
    $resGambar = $selectClient->query($cekGambarQuery);
    $pathGambarLama = null;
    if ($resGambar->numRows() > 0) {
        $pathGambarLama = (string)$resGambar[0]->gambar;
    }

    $pathGambarFinal = $pathGambarLama; // Default pakai gambar lama jika tidak ada upload baru
    $fileBaruTerupload = false;

    // Cek jika user mengunggah file gambar baru
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $namaFileBaru = time() . '_kategori_' . strtolower($newName) . '.' . $file->getClientOriginalExtension();
        
        // Pindahkan file ke folder public/img/kategori/
        $file->move(public_path('img/kategori'), $namaFileBaru);
        $pathGambarFinal = 'img/kategori/' . $namaFileBaru;
        $fileBaruTerupload = true;
    }

    // PERBAIKAN LOGIKA BATAL: Batalkan HANYA jika nama TIDAK berubah DAN tidak ada file baru yang diupload
    if ($oldUri === $newUri && !$fileBaruTerupload) {
        return redirect()->back()->with('info', 'Tidak ada perubahan nama maupun gambar.');
    }

    // 4. Query SPARQL Fleksibel: Menangani perubahan URI subjek/objek sekalian memperbarui triple c:gambarKategori
    $updateQuery = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        
        # 1. Hapus semua data lama yang berkaitan dengan URI lama, termasuk gambar lamanya
        DELETE { 
            <{$oldUri}> ?p ?o . 
            ?s ?p2 <{$oldUri}> .
            <{$oldUri}> c:gambarKategori ?g .
        }
        # 2. Masukkan struktur data dengan URI baru
        INSERT { 
            <{$newUri}> ?p ?o .
            ?s ?p2 <{$newUri}> .
        }
        WHERE {
            { <{$oldUri}> ?p ?o . FILTER(?p != c:gambarKategori) }
            UNION
            { ?s ?p2 <{$oldUri}> . }
            UNION
            { OPTIONAL { <{$oldUri}> c:gambarKategori ?g . } }
        };

        # 3. Masukkan triple gambarKategori yang paling baru ke subjek yang baru/tetap
        INSERT DATA {
            <{$newUri}> c:gambarKategori '{$pathGambarFinal}' .
        }
    ";

    try {
        $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT', 'http://localhost:3030/ceraken_db/update'));
        $updateClient->update($updateQuery);
        
        // Jika transaksi ke Fuseki sukses dan ada gambar baru, hapus file fisik gambar lama dari penyimpanan lokal
        if ($fileBaruTerupload && $pathGambarLama && $pathGambarLama !== 'img/kategori/default.png' && file_exists(public_path($pathGambarLama))) {
            unlink(public_path($pathGambarLama));
        }
        
        return redirect()->back()->with('success', 'Kategori dan Cover Gambar berhasil diperbarui!');
    } catch (\Exception $e) {
        // ANTISIPASI: Jika transaksi ke Fuseki gagal, hapus gambar baru yang tadi terlanjur di-upload agar storage bersih
        if ($fileBaruTerupload && file_exists(public_path($pathGambarFinal))) {
            unlink(public_path($pathGambarFinal));
        }
        return redirect()->back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
    }
}

// 1. Tampilan List Individu per Kategori untuk Admin
public function adminShowIndividu($category)
{
    $query = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>

        SELECT ?individu ?nama
        WHERE {
            ?individu rdf:type ?class .
            OPTIONAL { ?individu c:namaKebudayaan ?nama }
            FILTER (REGEX(STR(?class), '$category$', 'i'))
        }
    ";

    $results = $this->sparql->query($query);
    return view('admin.individu.index', [
        'individuals' => $results,
        'category' => $category
    ]);
}



public function storeIndividu(Request $request, $category)
{
    // 1. Validasi input untuk memastikan kolom nama terisi
    $request->validate([
        'nama' => 'required|string|max:255'
    ]);

    // 2. Mengubah spasi menjadi underscore agar menjadi URI yang valid (Contoh: "Ambu Putih" -> "Ambu_Putih")
    $namaIndividu = str_replace(' ', '_', trim($request->nama));
    
    // 3. Namespace menggunakan tanda PAGAR (#) di ujungnya agar sama persis dengan format Fuseki Anda
    $namespace = "http://www.semanticweb.org/dayua/ontologies/2026/1/untitled-ontology-14#";
    
    // 4. Susun Query SPARQL INSERT DATA
    $updateQuery = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX owl: <http://www.w3.org/2002/07/owl#>
        PREFIX c: <$namespace>
        
        INSERT DATA { 
            c:{$namaIndividu} rdf:type owl:NamedIndividual .
            
            c:{$namaIndividu} rdf:type c:{$category} .
            
            c:{$namaIndividu} c:namaKebudayaan '{$request->nama}' .
        }
    ";
    
    try {
        // 5. Eksekusi query menggunakan client SPARQL Update
        $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT'));
        $updateClient->update($updateQuery);

        return redirect()->back()->with('success', 'Individu baru berhasil ditambahkan ke Jena Fuseki!');
    } catch (\Exception $e) {
        // Menangkap error jika server Fuseki mati atau terjadi kesalahan sintaks query
        return redirect()->back()->with('error', 'Gagal menyimpan ke Fuseki: ' . $e->getMessage());
    }
}

// 3. Update Individu
public function updateIndividu(Request $request, $category, $uri)
{
     $request->validate([
        'nama' => 'required|string|max:255'
    ]);
    $decodedParam = urldecode($uri);
    $oldUri =  base64_decode($decodedParam);

    if (!$oldUri) {
        return redirect()->back()->with('error', 'Gagal memproses ID entitas individu.');
    }
    $inputName = trim($request->nama);
    $newName = str_replace(' ', '_', $request->nama);
    $namespace = "http://www.semanticweb.org/dayua/ontologies/2026/1/untitled-ontology-14/";
    $newUri = $namespace . $newName;

    // Bersihkan nama kategori dari sisa decode URL jika ada
    $categoryClean = (base64_decode($category) !== false) ? basename(base64_decode($category)) : basename($category);

    // Jika tidak ada perubahan nama, jangan tembak query ke Fuseki
    if ($oldUri === $newUri) {
        return redirect()->back()->with('info', 'Tidak ada perubahan nama.');
    }

    $updateQuery = "
        PREFIX rdfs: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        
        DELETE { 
            <$oldUri> ?p ?o . 
            ?s ?p2 <$oldUri> .
        }
        INSERT { 
            <$newUri> ?p ?o .
            ?s ?p2 <$newUri> .
        }
        WHERE {
            { <$oldUri> ?p ?o . }
            UNION
            { ?s ?p2 <$oldUri> . }
        }
    ";

    

    $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT'));
    $updateClient->update($updateQuery);

    return redirect()->back()->with('success', 'Individu berhasil diperbarui!');
}

// 4. Hapus Individu (Delete)
public function destroyIndividu($uri)
{
    $decodedUri = base64_decode($uri);
    $updateQuery = "DELETE WHERE { <$decodedUri> ?p ?o . }";

    $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT'));
    $updateClient->update($updateQuery);

    return redirect()->back()->with('success', 'Individu berhasil dihapus!');
}
// Di dalam CultureController

public function showDetail($id) {

    $cleanId = str_replace(' ', '_', $id);

    $query = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX : <http://www.semanticweb.org/dayua/ontologies/2026/1/>

        SELECT ?deskripsi ?foto WHERE {
            :{$cleanId} rdfs:comment ?deskripsi .
            OPTIONAL { :{$cleanId} :hasImage ?foto . }
        }
    ";

    $results = $this->sparql->query($query);

    return view('detail', [
        'nama' => $id,
        'detail' => (!empty($results) && isset($results[0])) ? $results[0] : null
    ]);
}





public function search(Request $request)
    {
        $query = $request->input('query', '');

        try {
            // Menembak endpoint API Python Flask
            $response = Http::get('http://localhost:5000/api/search', [
                'query' => $query
            ]);

            if ($response->failed()) {
                return abort(500, 'Gagal mendapatkan data dari Python Ontologi Engine.');
            }

            // Data yang didapat sudah berupa objek bersih siap pakai
            $filteredResults = json_decode($response->body());

        } catch (\Exception $e) {
            return abort(500, 'Koneksi ke Python Engine terputus: ' . $e->getMessage());
        }

        // Lempar langsung ke view blade hasil pencarian luhur Anda
        return view('kebudayaan.search_result', [
            'results' => $filteredResults,
            'query' => $query
        ]);
    }


    

}