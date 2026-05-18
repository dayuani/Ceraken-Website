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
    $query = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        
        SELECT DISTINCT ?kategori
        WHERE {
            # Mencari semua class yang punya parent bernama 'kebudayaan' di ujung URI-nya
            ?kategori rdfs:subClassOf ?parent .
            FILTER (REGEX(STR(?parent), 'kebudayaan$', 'i')) 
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
    $namaKategori = str_replace(' ', '_', $request->nama);
    $updateQuery = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX c: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        INSERT DATA { c:$namaKategori rdfs:subClassOf c:kebudayaan . }
    ";
    
    // Gunakan endpoint UPDATE Fuseki (biasanya /update)
    $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT', 'http://localhost:3030/ceraken_db/update'));
    $updateClient->update($updateQuery);

    return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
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
// 4. Hapus Kategori (Delete)
    public function updateKategori(Request $request, $uri)
{
    $oldUri = base64_decode($uri);
    $newName = str_replace(' ', '_', $request->nama);
    
    
    $namespace = substr($oldUri, 0, strpos($oldUri, '#') + 1 ?: strrpos($oldUri, '/') + 1);
    $newUri = $namespace . $newName;

    // Query SPARQL
    $updateQuery = "
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        DELETE { <$oldUri> rdfs:subClassOf ?parent . }
        INSERT { <$newUri> rdfs:subClassOf ?parent . }
        WHERE  { <$oldUri> rdfs:subClassOf ?parent . }
    ";

    try {
        $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT', 'http://localhost:3030/ceraken_db/update'));
        $updateClient->update($updateQuery);
        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    } catch (\Exception $e) {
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

// 2. Tambah Individu Baru (Create)
public function storeIndividu(Request $request, $category)
{
    $namaIndividu = str_replace(' ', '_', $request->nama);
    $namespace = "http://www.semanticweb.org/dayua/ontologies/2026/1/";
    
    $updateQuery = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX c: <$namespace>
        
        INSERT DATA { 
            c:$namaIndividu rdf:type c:$category .
            c:$namaIndividu c:namaKebudayaan '{$request->nama}' .
        }
    ";
    
    $updateClient = new \EasyRdf\Sparql\Client(env('FUSEKI_UPDATE_ENDPOINT'));
    $updateClient->update($updateQuery);

    return redirect()->back()->with('success', 'Individu berhasil ditambahkan!');
}

// 3. Update Individu
public function updateIndividu(Request $request, $category, $uri)
{
    $oldUri = base64_decode($uri);
    $newName = str_replace(' ', '_', $request->nama);
    $namespace = "http://www.semanticweb.org/dayua/ontologies/2026/1/";
    $newUri = $namespace . $newName;

    $updateQuery = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX c: <$namespace>
        
        DELETE { <$oldUri> ?p ?o . }
        INSERT { 
            <$newUri> rdf:type c:$category .
            <$newUri> c:namaKebudayaan '{$request->nama}' .
        }
        WHERE { <$oldUri> ?p ?o . }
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
    // Bersihkan ID (ganti spasi dengan underscore)
    $cleanId = str_replace(' ', '_', $id);
    
    // Pastikan prefix ":" sesuai dengan base IRI ontologi Anda
    $query = "
        SELECT ?deskripsi ?foto WHERE {
            :{$cleanId} rdfs:comment ?deskripsi .
            OPTIONAL { :{$cleanId} :hasImage ?foto . }
        }
    ";

        return view('detail', [
            'nama' => $id,
            'detail' => (!empty($results) && isset($results[0])) ? $results[0] : null
        ]);
}
public function search(Request $request)
    {
       $query = $request->input('query');

    // Endpoint Fuseki
    $fusekiEndpoint = "http://localhost:3030/ceraken/query"; 

    // Query SPARQL untuk mengambil data INDIVIDU beserta relasinya
    $sparqlQuery = "
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
        PREFIX : <http://www.semanticweb.org/ceraken#> 

        SELECT ?individu ?nama ?deskripsi ?kategori ?gambar
        WHERE {
            ?individu rdf:type :Kebudayaan .
            OPTIONAL { ?individu :nama ?nama . }
            OPTIONAL { ?individu :deskripsi ?deskripsi . }
            OPTIONAL { ?individu :kategori ?kategori . }
            OPTIONAL { ?individu :gambar ?gambar . }
        }
    ";

    try {
        $response = Http::asForm()->post($fusekiEndpoint, [
            'query' => $sparqlQuery
        ]);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal terhubung ke Apache Jena Fuseki.']);
        }

        $responseData = $response->json();
        $bindings = $responseData['results']['bindings'] ?? [];

        $allIndividu = collect($bindings)->map(function ($item) {
            $rawNama = $item['nama']['value'] ?? '';
            if (empty($rawNama) && isset($item['individu']['value'])) {
                $uri = $item['individu']['value'];
                $rawNama = (strpos($uri, '#') !== false) ? substr($uri, strpos($uri, '#') + 1) : basename($uri);
            }
            $cleanNama = str_replace('_', ' ', $rawNama);

            $rawKategori = $item['kategori']['value'] ?? 'Budaya';
            $cleanKategori = (strpos($rawKategori, '#') !== false) ? substr($rawKategori, strpos($rawKategori, '#') + 1) : basename($rawKategori);
            $cleanKategori = str_replace('_', ' ', $cleanKategori);

            return (object)[
                'uri' => $item['individu']['value'] ?? '',
                'nama' => $cleanNama,
                'deskripsi' => $item['deskripsi']['value'] ?? 'Tidak ada deskripsi detail untuk warisan budaya ini.',
                'kategori' => $cleanKategori,
                'gambar' => $item['gambar']['value'] ?? 'img/budaya/ritus/sanghyangaji/sanghyangaji.png'
            ];
        });

    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Koneksi Fuseki bermasalah: ' . $e->getMessage()]);
    }

    // ==========================================
    // BARIS DEBUGGING (Hapus setelah masalah selesai)
    // ==========================================
    // dd($allIndividu); 
    // ==========================================

    if (empty($query)) {
        return view('kebudayaan.search_results', [
            'results' => $allIndividu,
            'query' => $query
        ]);
    }

    // Filter menggunakan algoritma Boyer-Moore
    $filteredResults = $allIndividu->filter(function ($item) use ($query) {
        return \App\Helpers\BoyerMoore::search($item->nama, $query) || 
               \App\Helpers\BoyerMoore::search($item->deskripsi, $query) ||
               \App\Helpers\BoyerMoore::search($item->kategori, $query);
    });

    return view('kebudayaan.search_results', [
        'results' => $filteredResults,
        'query' => $query
    ]);
    }

}