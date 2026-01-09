<?php

namespace App\Controllers;
use App\Models\CommonModel;

class Home extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['general','menu']);
        $this->commonModel = new CommonModel();
    }

    public function index(): string
    {
        $data['title'] = 'The Hive Hostels GCC – #1 Student Accommodation in the Middle East';
        $data['meta_description'] = 'Discover premium student accommodation across the Middle East with The Hive Hostels. Fully furnished rooms, modern amenities, and a vibrant student community.';
        $data['presenceCities'] = $this->commonModel->allFetch(
            'aurus_cities',
            ['status' => 'Active'],
            'sorting',   // column name
            'ASC'        // direction
        );
    
        return view('home', $data);
    }


     public function about(): string
    {
        return view('about', [
            'title' => 'About The Hive | Premium Student Living in GCC',
            'meta_description' => 'Learn about The Hive – redefining student co-living across the Middle East.'
        ]);
    }

    public function hostel(): string
    {
        
        $db = \Config\Database::connect();
    
        /* ================= PAGINATION ================= */
        $page    = max(1, (int) $this->request->getGet('page'));
        $perPage = 6;
        
        $limit = $page * $perPage;

    
        /* ================= DROPDOWN DATA ================= */
        $cities = $this->commonModel->allFetch(
            'aurus_cities',
            ['status' => 'Active']
        );
    
        $occupancyList = $this->commonModel->allFetch(
            'aurus_occupancy',
            ['status' => 'Active']
        );
    
        /* ================= BASE QUERY ================= */
        $builder = $db->table('aurus_hostels h');
        $builder->where('h.status', 'Active');
    
        /* ================= GET FILTERS ================= */
        $city    = $this->request->getGet('city');
        $gender  = $this->request->getGet('gender');
        $sharing = $this->request->getGet('sharing');
    
        /* ================= CITY FILTER ================= */
        if (!empty($city)) {
            $builder->where('h.h_city', $city);
        }
    
        /* ================= GENDER FILTER ================= */
        if (!empty($gender)) {
            $builder->where('h.h_type', $gender);
        }
    
        /* ================= SHARING FILTER ================= */
        if (!empty($sharing)) {
    
            $subQuery = $db->table('aurus_hostel_occupancy ho')
                ->distinct()
                ->select('ho.host_id')
                ->join(
                    'aurus_occupancy o',
                    'o.id = ho.occupancyid AND o.status = "Active"',
                    'inner'
                )
                ->where('o.occname', $sharing)
                ->get()
                ->getResultArray();
    
            $hostIds = array_column($subQuery, 'host_id');
    
            if (empty($hostIds)) {
                return view('hostel', [
                    'hostels'       => [],
                    'cities'        => $cities,
                    'occupancyList' => $occupancyList,
                    'page'          => $page,
                    'perPage'       => $perPage,
                    'total'         => 0
                ]);
            }
    
            $builder->whereIn('h.id', $hostIds);
        }
    
        /* ================= TOTAL COUNT ================= */
        $countBuilder = clone $builder;
        $total = $countBuilder->countAllResults(false);
    
        /* ================= FETCH PAGINATED DATA ================= */
        $hostels = $builder
            ->groupBy('h.id')
            ->orderBy('h.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    
        /* ================= ENRICH HOSTEL DATA ================= */
        foreach ($hostels as $h) {
    
            // City
            $h->city = $this->commonModel->fs(
                'aurus_cities',
                ['id' => $h->h_city]
            );
    
            // Locality
            $localityNames = [];
            if (!empty($h->h_locality)) {
                foreach (explode(',', $h->h_locality) as $lid) {
                    $loc = $this->commonModel->fs(
                        'aurus_locality',
                        ['id' => trim($lid), 'status' => 'Active']
                    );
                    if ($loc) {
                        $localityNames[] = $loc->localityname;
                    }
                }
            }
    
            $h->location_text = implode(', ', $localityNames);
            if (!empty($h->city->cityname)) {
                $h->location_text .= ($h->location_text ? ', ' : '') . $h->city->cityname;
            }
    
            // Occupancies
            $h->occupancies = $this->commonModel->allFetch(
                'aurus_hostel_occupancy',
                ['host_id' => $h->id]
            );
    
            foreach ($h->occupancies as $o) {
                $occ = $this->commonModel->fs(
                    'aurus_occupancy',
                    ['id' => $o->occupancyid, 'status' => 'Active']
                );
                $o->occname = $occ->occname ?? '';
            }
    
            // Amenities
            $h->amenities = [];
            if (!empty($h->amen_avb)) {
                foreach (explode(',', $h->amen_avb) as $aid) {
                    $am = $this->commonModel->fs(
                        'aurus_amenity',
                        ['id' => trim($aid)]
                    );
                    if ($am) {
                        $h->amenities[] = $am;
                    }
                }
            }
    
            // Subtitle (SAFE)
            $plain = trim(strip_tags($h->description ?? ''));
            $words = preg_split('/\s+/', $plain);
            $h->subtitle = count($words) > 25
                ? implode(' ', array_slice($words, 0, 25)) . '...'
                : $plain;
        }
        
        $presenceCities = $this->commonModel->allFetch(
            'aurus_cities',
            ['status' => 'Active'],
           
        );

    // ================= SEO (DYNAMIC & SAFE) =================

$seoTitle = 'Student Hostels Across the Middle East | The Hive Hostels';
$seoDesc  = 'Explore premium student hostels across the Middle East with modern amenities and safe student living.';
$seoKey   = 'student hostel middle east, hive hostels, student accommodation';

// City SEO
if (!empty($city)) {
    $cityObj = $this->commonModel->fs('aurus_cities', ['id' => $city]);

    if ($cityObj) {
        $seoTitle = $cityObj->meta_title
            ?: 'Student Hostels in ' . $cityObj->cityname . ' | The Hive Hostels';

        $seoDesc = $cityObj->meta_description
            ?: 'Discover premium student hostels in ' . $cityObj->cityname .
               ' with modern amenities and a vibrant student community.';

        $seoKey = $cityObj->meta_keyword
            ?: strtolower($cityObj->cityname) . ', student hostel';
    }
}

// Housing type SEO (Boys / Girls / Mixed)
if (!empty($gender)) {
    $seoTitle = ucfirst($gender) . ' Hostels in ' . ($cityObj->cityname ?? 'Middle East') .
        ' | The Hive Hostels';

    $seoDesc = ucfirst($gender) . ' student accommodation in ' .
        ($cityObj->cityname ?? 'the Middle East') .
        ' with safe and modern facilities.';
}

// Sharing SEO
if (!empty($sharing)) {
    $seoTitle = ucfirst($sharing) . ' Sharing ' . $seoTitle;
    $seoDesc  = 'Explore ' . strtolower($sharing) .
        ' sharing hostels with affordable pricing and great amenities. ' . $seoDesc;
}

// Result-count SEO (optional but powerful)
if (!empty($total)) {
    $seoDesc .= ' Currently showing ' . $total . ' available hostels.';
}

        return view('hostel', [

            'meta_title'       => $seoTitle,
            'meta_description' => $seoDesc,
            'meta_keyword'     => $seoKey,
            'hostels'       => $hostels,
            'cities'        => $cities,
            'presenceCities' => $presenceCities,
            'occupancyList' => $occupancyList,
            'page'          => $page,
            'perPage'       => $perPage,
            'total'         => $total
        ]);
    }
    
public function hostelsByCity($slug)
{
    $db = \Config\Database::connect();

    /* ================= CITY ================= */
    $city = $this->commonModel->fs(
        'aurus_cities',
        ['slug' => $slug, 'status' => 'Active']
    );

    if (!$city) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    /* ================= PAGINATION ================= */
    $page    = max(1, (int) $this->request->getGet('page'));
    $perPage = 6;
    $limit   = $page * $perPage;

    /* ================= DROPDOWNS ================= */
    $cities        = $this->commonModel->allFetch('aurus_cities', ['status' => 'Active']);
    $occupancyList = $this->commonModel->allFetch('aurus_occupancy', ['status' => 'Active']);

    /* ================= BASE QUERY ================= */
    $builder = $db->table('aurus_hostels h')
        ->where('h.status', 'Active')
        ->where('h.h_city', $city->id);

    /* ================= FILTERS ================= */
    $gender  = $this->request->getGet('gender');
    $sharing = $this->request->getGet('sharing');

    if (!empty($gender)) {
        $builder->where('h.h_type', $gender);
    }

    if (!empty($sharing)) {

        // ✅ FIXED DISTINCT QUERY
        $subQuery = $db->table('aurus_hostel_occupancy ho')
            ->distinct()
            ->select('ho.host_id')
            ->join('aurus_occupancy o', 'o.id = ho.occupancyid')
            ->where('o.occname', $sharing)
            ->where('o.status', 'Active')
            ->get()
            ->getResultArray();

        $hostIds = array_column($subQuery, 'host_id');

        if (empty($hostIds)) {
            $hostels = [];
            $total   = 0;

            return view('city-wise-hostels', [
                 'meta_title' =>
                $city->meta_title
                    ?: 'Student Hostels in ' . $city->cityname . ' | The Hive Hostels',
            
                'meta_description' =>
                    $city->meta_desc
                    ?: 'Explore premium student hostels in ' . $city->cityname .
                       '. Safe, modern, community-driven living by The Hive Hostels.',
            
                'meta_keyword' =>
                    $city->meta_keyword
                    ?: strtolower($city->cityname) . ', student hostel, hive hostels',
                'hostels'        => $hostels,
                'cities'         => $cities,
                'occupancyList'  => $occupancyList,
                'page'           => $page,
                'perPage'        => $perPage,
                'total'          => $total,
                'selectedCity'   => $city,
                'hideCityFilter' => true
            ]);
        }

        $builder->whereIn('h.id', $hostIds);
    }

    /* ================= TOTAL ================= */
    $total = (clone $builder)->countAllResults(false);

    /* ================= DATA ================= */
    $hostels = $builder
        ->groupBy('h.id')
        ->orderBy('h.id', 'DESC')
        ->limit($limit)
        ->get()
        ->getResult();

    /* ================= ENRICH ================= */
    foreach ($hostels as $h) {

        $h->city = $city;

        // Location text
        $localityNames = [];
        if (!empty($h->h_locality)) {
            foreach (explode(',', $h->h_locality) as $lid) {
                $loc = $this->commonModel->fs(
                    'aurus_locality',
                    ['id' => trim($lid), 'status' => 'Active']
                );
                if ($loc) {
                    $localityNames[] = $loc->localityname;
                }
            }
        }

        $h->location_text = implode(', ', $localityNames);
        $h->location_text .= ($h->location_text ? ', ' : '') . $city->cityname;

        // Occupancies
        $h->occupancies = $this->commonModel->allFetch(
            'aurus_hostel_occupancy',
            ['host_id' => $h->id]
        );

        foreach ($h->occupancies as $o) {
            $occ = $this->commonModel->fs(
                'aurus_occupancy',
                ['id' => $o->occupancyid, 'status' => 'Active']
            );
            $o->occname = $occ->occname ?? '';
        }

        // Amenities
        $h->amenities = [];
        if (!empty($h->amen_avb)) {
            foreach (explode(',', $h->amen_avb) as $aid) {
                $am = $this->commonModel->fs('aurus_amenity', ['id' => trim($aid)]);
                if ($am) {
                    $h->amenities[] = $am;
                }
            }
        }

        // Subtitle
        $plain = trim(strip_tags($h->description ?? ''));
        $words = preg_split('/\s+/', $plain);
        $h->subtitle = count($words) > 25
            ? implode(' ', array_slice($words, 0, 25)) . '...'
            : $plain;
    }
        $presenceCities = $this->commonModel->allFetch(
            'aurus_cities',
            ['status' => 'Active'],
           
        );

    return view('city-wise-hostels', [
        'presenceCities' => $presenceCities,
        'hostels'        => $hostels,
        'cities'         => $cities,
        'occupancyList'  => $occupancyList,
        'page'           => $page,
        'perPage'        => $perPage,
        'total'          => $total,

        // 🔑 CITY CONTEXT
        'selectedCity'   => $city,
        'hideCityFilter' => true,
        'title'          => 'Student Hostels in ' . $city->cityname,
        'meta_description' =>
            'Explore premium student hostels in ' . $city->cityname .
            '. Safe, modern and community-driven living by The Hive Hostels.'
    ]);
}

    public function institute(): string
    {
        
        $db = \Config\Database::connect();
    
        /* ================= GET PARAMS ================= */
        $q     = trim($this->request->getGet('q'));
        $type  = $this->request->getGet('type'); // university | college
        $page  = max(1, (int) $this->request->getGet('page'));
    
        $perPage = 6;
        $limit   = $page * $perPage; // ✅ cumulative loading
    
        /* ================= BASE QUERY ================= */
        $builder = $db->table('aurus_college c');
        $builder->select('c.*');
        $builder->where('c.status', 'Active');
    
        /* ================= SEARCH ================= */
        if (!empty($q)) {
            $builder->groupStart()
                ->like('c.collegename', $q)
                ->orLike('c.location', $q)
                ->orWhereIn(
                    'c.cityid',
                    function ($sub) use ($q) {
                        return $sub->select('id')
                                   ->from('aurus_cities')
                                   ->like('cityname', $q);
                    }
                )
            ->groupEnd();
        }
    
        /* ================= TYPE FILTER ================= */
        if (!empty($type) && in_array($type, ['college', 'university'])) {
            $builder->where('c.institute_type', $type);
        }
    
        /* ================= TOTAL COUNT ================= */
        $countBuilder = clone $builder;
        $total = $countBuilder->countAllResults(false);
    
        /* ================= LOAD DATA ================= */
        $institutes = $builder
            ->orderBy('c.id', 'DESC')
            ->limit($limit)   // ✅ cumulative
            ->get()
            ->getResult();
    
        /* ================= ENRICH DATA ================= */
        foreach ($institutes as $i) {
    
            // City
            $i->city = $this->commonModel->fs(
                'aurus_cities',
                ['id' => $i->cityid]
            );
    
            // Amenities
            $i->amenities_list = [];
            if (!empty($i->amenities)) {
                foreach (explode(',', $i->amenities) as $aid) {
                    $am = $this->commonModel->fs(
                        'aurus_amenity',
                        ['id' => trim($aid), 'status' => 'Active']
                    );
                    if ($am) {
                        $i->amenities_list[] = $am;
                    }
                }
            }
        }
    
        return view('institute', [
           'title' => 'Student Accommodation Near Top Institutes in Middle East | The Hive Hostels',
            'meta_description' => 'Discover premium student accommodation near top universities and colleges across the Middle East. Safe, modern hostels with great amenities by The Hive.',

            'institutes' => $institutes,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
        ]);
    }
    
    public function hostelNearInstitute($slug)
    {
        $db = \Config\Database::connect();
    
        /* ================= COLLEGE + CITY ================= */
        $college = $db->table('aurus_college AS c')
            ->select('c.*, ct.cityname')
            ->join('aurus_cities AS ct', 'ct.id = c.cityid', 'left')
            ->where('c.slug', $slug)
            ->where('c.status', 'Active')
            ->get()
            ->getRow();
    
        if (!$college) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    
        /* ================= FILTER MASTER DATA ================= */
        $amenitiesList = $this->commonModel->allFetch(
            'aurus_amenity',
            ['status' => 'Active']
        );
    
        $occupancyList = $this->commonModel->allFetch(
            'aurus_occupancy',
            ['status' => 'Active']
        );
    
        /* ================= BASE HOSTEL QUERY ================= */
        $builder = $db->table('aurus_hostels h')
        ->select('h.*') 
        ->join('aurus_hostel_college hc', 'hc.host_id = h.id')
        ->where('hc.coll_id', $college->id)
        ->where('h.status', 'Active');
    
    
        /* ================= APPLY FILTERS ================= */
        $housing = $this->request->getGet('housing');
        $amenity = $this->request->getGet('amenity');
        $occ     = $this->request->getGet('occ');
        $price   = $this->request->getGet('price');
    
        if (!empty($housing)) {
            $builder->where('h.h_type', $housing);
        }
    
        if (!empty($price)) {
            $builder->where('h.start_price <=', $price);
        }
    
        if (!empty($amenity)) {
            foreach ($amenity as $a) {
                $builder->like('h.amen_avb', $a);
            }
        }
    
        if (!empty($occ)) {

            $subQuery = $db->table('aurus_hostel_occupancy ho')
                ->select('ho.host_id')
                ->whereIn('ho.occupancyid', $occ)
                ->groupBy('ho.host_id')
                ->having('COUNT(DISTINCT ho.occupancyid) =', count($occ))
                ->get()
                ->getResultArray();
        
            $hostIds = array_column($subQuery, 'host_id');
        
            if (empty($hostIds)) {
                return view('hostel-near-institute', [
                    'college'      => $college,
                    'hostels'      => [],
                    'amenities'    => $amenitiesList,
                    'occupancies'  => $occupancyList
                ]);
            }
        
            $builder->whereIn('h.id', $hostIds);
        }
        
    
        $hostels = $builder
            ->groupBy('h.id')
            ->orderBy('h.id', 'DESC')
            ->get()
            ->getResult();
    
        /* ================= ENRICH HOSTEL DATA (SAME AS hostel()) ================= */
        foreach ($hostels as $h) {
    
            /* ---- CITY ---- */
            $h->city = $this->commonModel->fs(
                'aurus_cities',
                ['id' => $h->h_city]
            );
    
            /* ---- LOCATION TEXT ---- */
            $localityNames = [];
            if (!empty($h->h_locality)) {
                foreach (explode(',', $h->h_locality) as $lid) {
                    $loc = $this->commonModel->fs(
                        'aurus_locality',
                        ['id' => trim($lid), 'status' => 'Active']
                    );
                    if ($loc) {
                        $localityNames[] = $loc->localityname;
                    }
                }
            }
    
            $h->location_text = implode(', ', $localityNames);
            if (!empty($h->city->cityname)) {
                $h->location_text .= ($h->location_text ? ', ' : '') . $h->city->cityname;
            }
    
            /* ---- OCCUPANCIES ---- */
            $h->occupancies = [];

            $mappedOcc = $this->commonModel->allFetch(
                'aurus_hostel_occupancy',
                ['host_id' => $h->id]
            );
            
            foreach ($mappedOcc as $o) {
            
                $occData = $this->commonModel->fs(
                    'aurus_occupancy',
                    ['id' => $o->occupancyid, 'status' => 'Active']
                );
            
                if ($occData) {
                    $h->occupancies[] = (object)[
                        'occname' => $occData->occname
                    ];
                }
            }
            
    
            /* ---- AMENITIES ---- */
            $h->amenities = [];
            if (!empty($h->amen_avb)) {
                foreach (explode(',', $h->amen_avb) as $aid) {
                    $am = $this->commonModel->fs(
                        'aurus_amenity',
                        ['id' => trim($aid)]
                    );
                    if ($am) {
                        $h->amenities[] = $am;
                    }
                }
            }
    
            /* ---- SUBTITLE ---- */
            $plain = trim(strip_tags($h->description ?? ''));
            $words = preg_split('/\s+/', $plain);
            $h->subtitle = count($words) > 25
                ? implode(' ', array_slice($words, 0, 25)) . '...'
                : $plain;
        }
    
        return view('hostel-near-institute', [
             'title'            => 'Hostels Near ' . $college->collegename .
                              (!empty($college->cityname) ? ', ' . $college->cityname : '') .
                              ' | The Hive Hostels',

        'meta_description' => 'Discover premium student hostels near ' .
                              $college->collegename .
                              (!empty($college->cityname) ? ' in ' . $college->cityname : '') .
                              '. Safe, fully furnished rooms with modern amenities. Book your stay with The Hive Hostels.',
            'college'        => $college,
            'hostels'        => $hostels,
            'amenities'      => $amenitiesList,
            'occupancies'    => $occupancyList
        ]);
    }
    

    public function viewRoom($slug)
    {
        $db = \Config\Database::connect();
    
        /* ================= HOSTEL ================= */
        $hostel = $this->commonModel->fs(
            'aurus_hostels',
            ['slug' => $slug, 'status' => 'Active']
        );
    
        if (!$hostel) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    
        /* ================= GALLERY ================= */
        $hostel->galleryImages = [];
        if (!empty($hostel->gallery)) {
            $hostel->galleryImages = array_values(array_filter(
                array_map('trim', explode(',', $hostel->gallery))
            ));
        }
    
        /* ================= AMENITIES ================= */
        $amenities = [];
        if (!empty($hostel->amen_avb)) {
            foreach (explode(',', $hostel->amen_avb) as $aid) {
                $am = $this->commonModel->fs(
                    'aurus_amenity',
                    ['id' => trim($aid), 'status' => 'Active']
                );
                if ($am) {
                    $amenities[] = $am;
                }
            }
        }
    
        /* ================= ROOMS / OCCUPANCY ================= */
        $rooms = $db->table('aurus_hostel_occupancy ho')
            ->select('
                ho.id,
                ho.host_id,
                ho.occupancyid,
                ho.startingp,
                ho.shortdesc,
                o.occname,
                o.features
            ')
            ->join('aurus_occupancy o', 'o.id = ho.occupancyid', 'inner')
            ->where('ho.host_id', $hostel->id)
            ->where('o.status', 'Active')
            ->orderBy('o.id', 'ASC') // Single → Double → Triple
            ->get()
            ->getResult();
    
        /* ================= DEFAULT SELECTED ROOM ================= */
        $defaultRoom = !empty($rooms) ? $rooms[0] : null;
        $title = $hostel->hostelname . ' | Student Hostel in ' . ($hostel->cityname ?? 'Middle East') . ' - The Hive';
    
        $meta_description = 'Book ' . $hostel->hostelname .
            ', a premium student hostel in ' . ($hostel->cityname ?? 'the Middle East') .
            '. Fully furnished rooms, modern amenities, and safe student living near top universities.';

        return view('viewRoom', [
            'hostel'      => $hostel,
            'amenities'   => $amenities,
            'rooms'       => $rooms,
            'defaultRoom' => $defaultRoom,
            'title'           => $title,
            'meta_description'=> $meta_description
        ]);
    }
    
       
    
    













































    public function getStates($cid)
    {
        $data1['allstates']=$this->commonModel->allFetch('aurus_states',array('country_id'=>$cid));
        return view('get-states-by-country',$data1);
    }
    
    public function getCitywiseLocality($cid)
    {
         $data1['alllocality']=$alllocality=$this->commonModel->allFetch('aurus_locality',array('cityid'=>$cid));
       
        foreach($alllocality as $lo)
        {
            echo '<option value="'.$lo->id.'">'.$lo->localityname.'</option>';
        }
    }
    
    public function getCityLocality()
    {
        $cid = $this->request->getVar('cityId');  // Get city ID from the request
    
         if ($cid) {
            // Fetch the localities from the database based on the city ID
            $localities = $this->commonModel->allFetch('aurus_locality', array('cityid' => $cid));
    
            // Fetch city slug based on the city ID
            $city = $this->commonModel->fs('aurus_cities', array('id' => $cid));
            $citySlug = $city ? $city->slug : '';
    
            // Add city slug to each locality and return the data
            foreach ($localities as &$locality) {
                $locality->city_slug = $citySlug;  // Add city slug to locality data
            }
    
            // Return the localities with city slug as a JSON response
            echo json_encode($localities);  
        } else {
            // Return empty array if no city ID is provided
            echo json_encode([]);  
        }
    }


    
    public function getCitywiseInstitute($cid){
        $data1['allcollege']=$allcollege=$this->commonModel->allFetch('aurus_college',array('cityid'=>$cid));
        echo '<option value="" selected hidden>Select Institute</option>';
        foreach($allcollege as $lo)
        {
            echo '<option value="'.$lo->id.'">'.$lo->collegename.'</option>';
        } 
    }
    public function getCountrywiseState($cid)
    {
         $data1['allstates']=$allstates=$this->commonModel->allFetch('liv_states',array('country_id'=>$cid));
        echo '<option value="" selected hidden>Select State</option>';
        foreach($allstates as $co)
        {
            echo '<option value="'.$co->id.'">'.$co->name.'</option>';
        }
    }
    public function getHostelByCity($cid)
    {
         $data1['allhostels']=$allhostels=$this->commonModel->allFetch('liv_hostels',array('h_city'=>$cid));
         if(empty($allhostels))
         {
             echo '<option value="" selected hidden>Data Not found</option>';
         }
         else
         {
        echo '<option value="" selected hidden>Select Property</option>';
        foreach($allhostels as $co)
        {
            echo '<option value="'.$co->id.'">'.$co->hostelname.'</option>';
        }
         }
    }
    public function getRoomByHostel($cid)
    {
         $data1['allhostels']=$allhostels=$this->commonModel->allFetch('liv_inventory',array('hostel_id'=>$cid));
        //  print_r($allhostels);
        //  exit;
        $uniqueRooms = [];
    $result = [];

    foreach ($allhostels as $item) {
        $roomNo = $item->room_no;

        if (!in_array($roomNo, $uniqueRooms)) {
            $uniqueRooms[] = $roomNo;
            $result[] = $item;
        }
    }
         if(empty($allhostels))
         {
             echo '<option value="" selected hidden>Data Not found</option>';
         }
         else
         {
        echo '<option value="" selected hidden>Select Room</option>';
        foreach($result as $co)
        {
            echo '<option value="'.$co->room_no.'">'.$co->room_no.'</option>';
        }
         }
    }
    public function getStudentsByRoom($roomNo,$hostelid)
    {
         $data1['allbookings']=$allbookings=$this->commonModel->allFetch('liv_booking',array('hostelid'=>$hostelid,'roomNumber'=>$roomNo, 'paymentStatus!='=>0,'bookingStatus!='=>0, 'checkOutDate>'=>$this->todaysdate));
        //  print_r($allbookings);
        //  exit;
         if(empty($allbookings))
         {
             echo '<option value="" selected hidden>Data Not found</option>';
         }
         else
         {
        echo '<option value="" selected hidden>Select Name</option>';
        foreach($allbookings as $co)
        {
             $cid=$co->customerid;
             $stud=$this->commonModel->fs('liv_customers',array('id'=>$cid));
            echo '<option value="'.$cid.'">'.$stud->name.'</option>';
        }
         }
    }
    public function getStatewiseCity($cid)
    {
         $data1['allcities']=$allcities=$this->commonModel->allFetch('liv_allcities',array('state_id'=>$cid));
        echo '<option value="" selected hidden>Select City</option>';
        foreach($allcities as $co)
        {
            echo '<option value="'.$co->id.'">'.$co->name.'</option>';
        }
    }
    public function getCitywiseHostels($cid)
    {
         $allhost=$this->commonModel->allFetch('liv_hostels',array('h_city'=>$cid));
        echo '<option value="" selected hidden>Select Hostel</option>';
        foreach($allhost as $co)
        {
            if(@$_GET['hostelid']==$co->id) {$sl= 'selected';} else {$sl='';}
            echo '<option value="'.$co->id.'" '.$sl.'>'.$co->hostelname.'</option>';
        }
    }
     public function getCitywiseHostelsSelect2($cid)
    {
         $allhost=$this->commonModel->allFetch('liv_hostels',array('h_city'=>$cid));
        foreach($allhost as $co)
        {
            if($_GET['hostelid']==$co->id) {$sl= 'selected';} else {$sl='';}
            echo '<option value="'.$co->id.'" '.$sl.'>'.$co->hostelname.'</option>';
        }
    }
    
public function saveTour()
{
    // JSON request only
    $data = $this->request->getJSON(true);

    // ✅ Validation (only required fields)
    $rules = [
        'name'      => 'required|min_length[2]',
        'phone'     => 'required|numeric|exact_length[10]',
        'city'      => 'required',
        'visittime' => 'required',
    ];

    if (!$this->validateData($data, $rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors()
        ]);
    }

    // ✅ Prepare data EXACTLY as table structure
    $insertData = [
        'username'   => trim($data['name']),
        'userphone'  => trim($data['phone']),
        'city'       => $data['city'],
        'hostel'     => $data['hostel'] ?? null,
        'visit_time' => $data['visittime'],
        'occu_id' => $data['configuration_id'], // ✅ HERE

        'created'    => date('Y-m-d H:i:s'),
    ];

    // ✅ Insert into aurus_landingCallback
    $db = \Config\Database::connect();
    $db->table('aurus_landingCallback')->insert($insertData);

    return $this->response->setJSON([
        'status'  => 'success',
        'message' => 'Thank you! Our team will contact you shortly.'
    ]);
}
public function saveEnquiry()
{
    $data = $this->request->getJSON(true);

    $rules = [
        'name'    => 'required|min_length[2]',
        'email'   => 'required|valid_email',
        'phone'   => 'required|numeric|exact_length[10]',
        'message' => 'required|min_length[5]',
    ];

    if (!$this->validateData($data, $rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors()
        ]);
    }

    $insert = [
        'name'       => trim($data['name']),
        'email'      => trim($data['email']),
        'phone'      => trim($data['phone']),
        'message'    => trim($data['message']),
        'created_at' => date('Y-m-d H:i:s')
    ];

    \Config\Database::connect()
        ->table('aurus_enquiries')
        ->insert($insert);

    return $this->response->setJSON([
        'status'  => 'success',
        'message' => 'Thank you for contacting us. We will get back to you shortly.'
    ]);
}


}
