from flask import Flask, request, jsonify
import requests
import re

app = Flask(__name__)

def bad_character_heuristic(pattern):
    bad_char = {}
    m = len(pattern)
    for i in range(m):
        bad_char[pattern[i]] = i
    return bad_char

def boyer_moore_search(text, pattern):
    if not text or not pattern:
        return False
        
    # Normalisasi spasi dan huruf kecil
    text = " ".join(text.lower().strip().split())
    pattern = " ".join(pattern.lower().strip().split())
    
    n, m = len(text), len(pattern)
    if m > n: return False
    
    bad_char = bad_character_heuristic(pattern)
    s = 0
    match_found = False
    
    # Lakukan pencarian indeks substring menggunakan Boyer-Moore
    while s <= (n - m):
        j = m - 1
        while j >= 0 and pattern[j] == text[s + j]:
            j -= 1
        if j < 0:
            # Substring ditemukan di indeks 's'. Sekarang, validasi batasan kata (Word Boundary)!
            
            # Cek karakter sebelum substring (harus spasi atau awal string)
            start_ok = (s == 0 or text[s - 1] == ' ')
            # Cek karakter setelah substring (harus spasi atau akhir string)
            end_ok = ((s + m) == n or text[s + m] == ' ')
            
            if start_ok and end_ok:
                return True # Benar-benar kata utuh yang berdiri sendiri
                
            # Jika hanya potongan kata (ex: "aji" di dalam "kerajinan"), geser terus pencariannya
            s += 1 
        else:
            s += max(1, j - bad_char.get(text[s + j], -1))
            
    return False

@app.route('/api/search', methods=['GET'])
def api_search():
    query = request.args.get('query', '').strip()
    fuseki_endpoint = "http://localhost:3030/ceraken_db/query"
    
    sparql_query = """
        PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
        PREFIX owl: <http://www.w3.org/2002/07/owl#>
        PREFIX dby: <http://www.semanticweb.org/dayua/ontologies/2026/1/>
        
        SELECT DISTINCT ?individu ?kategori ?deskripsi ?gambar
        WHERE {
            ?individu rdf:type owl:NamedIndividual .
            OPTIONAL { 
                ?individu rdf:type ?kategori .
                FILTER (?kategori != owl:NamedIndividual)
            }
            OPTIONAL { ?individu dby:deskripsi ?deskripsi }
            OPTIONAL { ?individu dby:gambar ?gambar }
        }
    """
    
    try:
        response = requests.post(fuseki_endpoint, data={'query': sparql_query})
        bindings = response.json().get('results', {}).get('bindings', [])
        
        all_individu = []
        parsed_uris = set()
        
        for binding in bindings:
            uri = binding.get('individu', {}).get('value', '')
            if uri in parsed_uris: continue
                
            fragment = uri.split('#')[-1] if '#' in uri else uri.split('/')[-1]
            nama_final = re.sub(r'^\d+', '', fragment.replace('untitled-ontology-', '').replace('_', ' ').replace('-', ' ')).strip().title()
            
            kategori_raw = binding.get('kategori', {}).get('value', 'Kebudayaan')
            kategori_fragment = kategori_raw.split('#')[-1] if '#' in kategori_raw else kategori_raw.split('/')[-1]
            kategori_final = kategori_fragment.replace('untitled-ontology-', '').replace('_', ' ').replace('-', ' ').strip().title()
            if not kategori_final or kategori_final.lower() == 'namedindividual':
                kategori_final = 'Kebudayaan'
                
            all_individu.append({
                'uri': uri,
                'nama': nama_final,
                'kategori': kategori_final,
                'deskripsi': binding.get('deskripsi', {}).get('value', ''),
                'gambar': binding.get('gambar', {}).get('value', '')
            })
            parsed_uris.add(uri)
            
        # Filter dengan validasi Boyer-Moore Kata Utuh
        if query:
            filtered = [i for i in all_individu if boyer_moore_search(i['nama'], query) or boyer_moore_search(i['kategori'], query)]
        else:
            filtered = all_individu
            
        return jsonify(filtered)
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    app.run(port=5000, debug=True)