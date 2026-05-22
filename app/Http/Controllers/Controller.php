namespace App\Http\Controllers;

use Illuminate\Http\Request;
use EasyRdf\Sparql\Client;


class CultureController extends Controller
{
    <!-- private $sparql;

    public function __construct()
    {
        $this->sparql = new Client(env('FUSEKI_ENDPOINT'));
    }

    public function index()
    {
        $query = "
            PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
            PREFIX owl: <http://www.w3.org/2002/07/owl#>
            PREFIX c: <http://www.semanticweb.org/ontologi/ceraken#>

            SELECT ?kebudayaan ?nama ?wilayah
            WHERE {
                ?kebudayaan rdf:type/rdfs:subClassOf* c:Kebudayaan .
                ?kebudayaan c:namaKebudayaan ?nama .
                ?kebudayaan c:berasalDari ?wilayah .
            }
        ";

        $results = $this->sparql->query($query);
        return view('welcome', ['data' => $results]);
    } -->
}