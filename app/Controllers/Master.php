<?php

namespace App\Controllers;
use App\Models\AdminModel;
use App\Models\CommonModel;
use CodeIgniter\Files\File;
use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;

class Master extends BaseController
{
    public function __construct()
    {
    $this->session = \Config\Services::session();
    helper('general');
    $this->commonModel = new CommonModel();
    $this->loginid=session()->get('id');
    }
    
   
    #City
    
    public function city()
    {
        $data['alldata']=$this->commonModel->allFetchd('aurus_cities');
        $data['metatitle']="All Cities";
        return view('admin/masters/all-city', $data);
    }
    
    public function addCity()
    {
        $data['allcontries']=$this->commonModel->allFetch('aurus_countries');
        $data['metatitle']="Add New City";
        return view('admin/masters/add-city',$data);
    }

    public function createCity()
    {
       $save['countryid']=$this->request->getVar('country');
       $save['stateid']=$this->request->getVar('state');
       $save['cityname']=$this->request->getVar('city');
       $save['slug']=$this->request->getVar('slug');
       $save['sorting']=$this->request->getVar('sorting');
       
       $save['total_beds']    = $this->request->getVar('total_beds');
        // ✅ SEO Fields
        $save['meta_title']       = $this->request->getVar('meta_title');
        $save['meta_desc'] = $this->request->getVar('meta_desc');
        $save['meta_keyword']     = $this->request->getVar('meta_keyword');
       // lImage
    	$image = $this->request->getFile('icon');
    	if(!empty($image)){
    		if($image->isValid() && !$image->hasMoved()){
    			$file_name = $image->getName();
    			if($image->move('./uploads/city/',$file_name)){
    			    $path= base_url('/uploads/city/'.$file_name);
    				$save['image'] = $file_name;
    			}
    		}
    	}
    	$uniquename=[
                'city' => 'is_unique[aurus_cities.cityname]',
            ];
        $uniqueslug=[
                'slug' => 'is_unique[aurus_cities.slug]',
            ];
        if(!$this->validate($uniquename))
        {
            $this->session->setFlashdata('error', 'City already added.');
            return redirect()->to(base_url('admin/add-city'));
        }
        else if(!$this->validate($uniqueslug))
        {
            $this->session->setFlashdata('error', 'Slug already taken.');
            return redirect()->to(base_url('admin/add-city'));
        }
        else
        {
    	$savedata=$this->commonModel->insertData('aurus_cities',$save);
    	if($savedata)
          {
              $this->session->setFlashdata('success', 'City Added.');
              return redirect()->to(base_url('admin/city'));
          }
          else
          {
              $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
              return redirect()->to(base_url('admin/add-city'));
          }
        }
    }

    public function editCity($id)
    {
        $data['det']=$det=$this->commonModel->fs('aurus_cities',array('id'=>$id));
        $data['allcontries']=$this->commonModel->allFetch('aurus_countries');
        $data['allstates']=$this->commonModel->allFetch('aurus_states',array('country_id'=>$det->countryid));
        $data['metatitle']="Update City";
        return view('admin/masters/edit-city',$data);
    }
    public function updateCity()
    {
       $cid=$this->request->getVar('cid');
       $save['status']=$this->request->getVar('status');
       $save['countryid']=$this->request->getVar('country');
       $save['stateid']=$this->request->getVar('state');
       $save['cityname']=$this->request->getVar('city');
       $save['slug']=$this->request->getVar('slug');
       $save['sorting']=$this->request->getVar('sorting');
        // ✅ SEO Fields
        $save['meta_title']       = $this->request->getVar('meta_title');
        $save['meta_desc'] = $this->request->getVar('meta_desc');
        $save['meta_keyword']     = $this->request->getVar('meta_keyword');
        $save['total_beds']    = $this->request->getVar('total_beds');

       // lImage
    	$image = $this->request->getFile('icon');
    	if(!empty($image)){
    		if($image->isValid() && !$image->hasMoved()){
    			$file_name = $image->getName();
    			if($image->move('./uploads/city/',$file_name)){
    			    $path= base_url('/uploads/city/'.$file_name);
    				$save['image'] = $file_name;
    			}
    		}
    	}
    	$uniquename = [
        'city' => 'is_unique[aurus_cities.cityname,id,'.$cid.']',
    ];
    
    $uniqueslug = [
        'slug' => 'is_unique[aurus_cities.slug,id,'.$cid.']',
    ];
        if(!$this->validate($uniquename))
        {
            $this->session->setFlashdata('error', 'City already added.');
            return redirect()->to(base_url('admin/edit-city/'.$cid));
        }
        else if(!$this->validate($uniqueslug))
        {
            $this->session->setFlashdata('error', 'Slug already taken.');
            return redirect()->to(base_url('admin/edit-city/'.$cid));
        }
        else
        {
    	$updatedata=$this->commonModel->updateData('aurus_cities',$save,array('id'=>$cid));
    	if($updatedata)
          {
              $this->session->setFlashdata('success', 'City Updated.');
              return redirect()->to(base_url('admin/city'));
          }
          else
          {
              $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
              return redirect()->to(base_url('admin/edit-city/'.$cid));
          }
        }
    }
    
    public function deleteCity()
    {
        $deleteId = $this->request->getVar('deleteId');
        $del=$this->commonModel->deleteData('aurus_cities',array('id'=>$deleteId));
        if($del){
            $this->session->setFlashdata('success', 'City deleted.');
            return redirect()->to(base_url('admin/city'));
        }else{
            $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
            return redirect()->to(base_url('admin/city'));
        }
    }

// **************BED TYPE**********************
public function bedtype()
{
    $data['alldata']=$this->commonModel->allFetchd('aurus_bedtype');
    $data['metatitle']="All Bed Types";
    return view('admin/masters/all-bedtype', $data);
}

public function addBedtype()
{
    $data['metatitle']="Add New Bed Type";
    return view('admin/masters/add-bedtype',$data);
}

public function createBedType()
{
   $save['bedtype']=$this->request->getVar('bedtype');
   
	$uniquename=[
            'bedtype' => 'is_unique[aurus_bedtype.bedtype]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Bed Type already added.');
        return redirect()->to(base_url('admin/add-bed-type'));
    }
    else
    {
	$savedata=$this->commonModel->insertData('aurus_bedtype',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Bed Type Added.');
          return redirect()->to(base_url('admin/bed-type'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-city'));
      }
    }
}

public function editBedType($id)
{
    $data['det']=$det=$this->commonModel->fs('aurus_bedtype',array('id'=>$id));
    $data['metatitle']="Update Bed Type";
    return view('admin/masters/edit-bedtype',$data);
}

public function updateBedType()
{
   $save['bedtype']=$this->request->getVar('bedtype');
   $save['status']=$this->request->getVar('status');
   $bid=$this->request->getVar('bid');
   
	$uniquename=[
            'bedtype' => 'is_unique[aurus_bedtype.bedtype,id,'.$bid.']',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Bed Type already added.');
        return redirect()->to(base_url('admin/edit-bed-type/'.$bid));
    }
    else
    {
	$savedata=$this->commonModel->updateData('aurus_bedtype',$save,array('id'=>$bid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Bed Type Updated.');
          return redirect()->to(base_url('admin/bed-type'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/edit-bed-type/'.$bid));
      }
    }
}

public function deleteBedType()
{
          $deleteId = $this->request->getVar('deleteId');
          $del=$this->commonModel->deleteData('aurus_bedtype',array('id'=>$deleteId));
          if($del)
          {
              $this->session->setFlashdata('success', 'Bed Type deleted.');
              return redirect()->to(base_url('admin/bed-type'));
          }
          else
          {
              $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
              return redirect()->to(base_url('admin/bed-type'));
          }
    }

// **************FLOOR**********************
public function floor()
{
    $data['alldata']=$this->commonModel->allFetchd('liv_floors');
    $data['metatitle']="All Floors";
    return view('admin/masters/all-floor', $data);
}

public function addFloor()
{
    $data['metatitle']="Add New Floor";
    return view('admin/masters/add-floor',$data);
}

public function createFloor()
{
   $save['floorname']=$this->request->getVar('floorname');
   
	$uniquename=[
            'floorname' => 'is_unique[liv_floors.floorname]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Floor already added.');
        return redirect()->to(base_url('admin/add-floor'));
    }
    else
    {
	$savedata=$this->commonModel->insertData('liv_floors',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Floor Added.');
          return redirect()->to(base_url('admin/floor'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-floor'));
      }
    }
}

public function editFloor($id)
{
    $data['det']=$det=$this->commonModel->fs('liv_floors',array('id'=>$id));
    $data['metatitle']="Update Floor";
    return view('admin/masters/edit-floor',$data);
}

public function updateFloor()
{
   $save['floorname']=$this->request->getVar('floorname');
   $save['status']=$this->request->getVar('status');
   $bid=$this->request->getVar('bid');
   
	$uniquename=[
            'floorname' => 'is_unique[liv_floors.floorname,id,'.$bid.']',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Floor already added.');
        return redirect()->to(base_url('admin/edit-floor/'.$bid));
    }
    else
    {
	$savedata=$this->commonModel->updateData('liv_floors',$save,array('id'=>$bid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Floor Updated.');
          return redirect()->to(base_url('admin/floor'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/edit-floor/'.$bid));
      }
    }
}

public function deleteFloor()
{
          $deleteId = $this->request->getVar('deleteId');
          $del=$this->commonModel->deleteData('liv_floors',array('id'=>$deleteId));
          if($del)
          {
              $this->session->setFlashdata('success', 'Floor deleted.');
              return redirect()->to(base_url('admin/floor'));
          }
          else
          {
              $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
              return redirect()->to(base_url('admin/floor'));
          }
    }

// **************OCCUPANCY**********************
public function occupancy()
{
    $data['alldata']=$this->commonModel->allFetchd('aurus_occupancy');
    $data['metatitle']="All Occupancy";
    return view('admin/masters/all-occupancy', $data);
}

public function addOccupancy()
{
    $data['metatitle']="Add New Occupancy";
    return view('admin/masters/add-occupancy',$data);
}

public function createOccupancy()
{
   $save['occname']=$this->request->getVar('occname');
   $save['features'] = $this->request->getVar('features'); // ✅ ADD THIS

   // lImage
	$image = $this->request->getFile('icon');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			if($image->move('./uploads/occupancy/',$file_name)){
			    $path= base_url('/uploads/occupancy/'.$file_name);
				$save['image'] = $file_name;
			}
		}
	}
	$uniquename=[
            'occname' => 'is_unique[aurus_occupancy.occname]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Occupancy already added.');
        return redirect()->to(base_url('admin/add-occupancy'));
    }
    else
    {
	$savedata=$this->commonModel->insertData('aurus_occupancy',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Occupancy Added.');
          return redirect()->to(base_url('admin/occupancy'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-occupancy'));
      }
    }
}

public function deleteOccupancy()
{
          $deleteId = $this->request->getVar('deleteId');
          $del=$this->commonModel->deleteData('aurus_occupancy',array('id'=>$deleteId));
          if($del)
          {
              $this->session->setFlashdata('success', 'Occupancy deleted.');
              return redirect()->to(base_url('admin/occupancy'));
          }
          else
          {
              $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
              return redirect()->to(base_url('admin/occupancy'));
          }
    }
    
public function editOccupancy($id)
{
    $data['metatitle']="Edit Occupancy";
    $data['det']=$det=$this->commonModel->fs('aurus_occupancy',array('id'=>$id));
    return view('admin/masters/edit-occupancy',$data);
}

public function updateOccupancy()
{
   $save['occname']=$this->request->getVar('occname');
   $save['features'] = $this->request->getVar('features'); // ✅ ADD THIS
   $save['status']=$this->request->getVar('status');
   $bid=$this->request->getVar('bid');
   
   // lImage
	$image = $this->request->getFile('icon');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			if($image->move('./uploads/occupancy/',$file_name)){
			    $path= base_url('/uploads/occupancy/'.$file_name);
				$save['image'] = $file_name;
			}
		}
	}
	$uniquename=[
            'occname' => 'is_unique[aurus_occupancy.occname,id,'.$bid.']',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Occupancy already added.');
        return redirect()->to(base_url('admin/edit-occupancy/'.$bid));
    }
    else
    {
	$savedata=$this->commonModel->updateData('aurus_occupancy',$save,array('id'=>$bid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Occupancy Updated.');
          return redirect()->to(base_url('admin/occupancy'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/edit-occupancy/'.$bid));
      }
    }
}

// **************AMENITIES**********************
public function amenity()
{
    $data['metatitle']="All Amenities";
    $data['alldata']=$this->commonModel->allFetchd('aurus_amenity');
    return view('admin/masters/all-amenity', $data);
}

public function addAmenity()
{
    $data['metatitle']="Add New Amenity";
    return view('admin/masters/add-amenity',$data);
}

public function createAmenity()
{
   $save['amenityname']=$this->request->getVar('amenityname');
   
   // lImage
	$image = $this->request->getFile('icon');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			if($image->move('./uploads/amenities/',$file_name)){
			    $path= base_url('/uploads/amenities/'.$file_name);
				$save['image'] = $file_name;
			}
		}
	}
	$uniquename=[
            'amenityname' => 'is_unique[aurus_amenity.amenityname]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Amenity already added.');
        return redirect()->to(base_url('admin/add-amenity'));
    }
    else
    {
	$savedata=$this->commonModel->insertData('aurus_amenity',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Amenity Added.');
          return redirect()->to(base_url('admin/amenities'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-amenity'));
      }
    }
}

public function deleteAmenity()
{
      $deleteId = $this->request->getVar('deleteId');
      $del=$this->commonModel->deleteData('aurus_amenity',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Amenity deleted.');
          return redirect()->to(base_url('admin/amenities'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/amenities'));
      }
}

public function editAmenity($id)
{
    $data['metatitle']="Update Amenity";
    $data['det']=$det=$this->commonModel->fs('aurus_amenity',array('id'=>$id));
    return view('admin/masters/edit-amenity',$data);
}

public function updateAmenity()
{
   $amid=$this->request->getVar('amid');
   $save['amenityname']=$this->request->getVar('amenityname');
   $save['status']=$this->request->getVar('status');
   
   // lImage
	$image = $this->request->getFile('icon');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			if($image->move('./uploads/amenities/',$file_name)){
			    $path= base_url('/uploads/amenities/'.$file_name);
				$save['image'] = $file_name;
			}
		}
	}
	$uniquename=[
            'amenityname' => 'is_unique[aurus_amenity.amenityname,id,'.$amid.']',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Amenity already added.');
        return redirect()->to(base_url('admin/edit-amenity'));
    }
    else
    {
	$savedata=$this->commonModel->updateData('aurus_amenity',$save,array('id'=>$amid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Amenity Updated.');
          return redirect()->to(base_url('admin/amenities'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-amenity'));
      }
    }
}
public function getCitywiseLocality($cityid)
{
    $localities = $this->commonModel->allFetchd(
        'aurus_locality',
        ['cityid' => $cityid, 'status' => 'Active']
    );

    $output = '<option value="">Select Locality</option>';

    if (!empty($localities)) {
        foreach ($localities as $loc) {
            $output .= '<option value="'.$loc->id.'">'.$loc->localityname.'</option>';
        }
    }

    return $this->response->setBody($output);
}

// Locality

public function locality($cityid)
{
    $data['alldata']=$this->commonModel->allFetchd('aurus_locality',array('cityid'=>$cityid));
    $citydet=$this->commonModel->fs('aurus_cities',array('id'=>$cityid));
    $data['cityid']=$cityid;
    $data['cityname']=$citydet->cityname;
    $data['metatitle']="Locality in ".$citydet->cityname;
    return view('admin/masters/all-locality', $data);
}

public function createLocality()
{
    $save['cityid']=$cityid=$this->request->getVar('cityid');
    $save['localityname']=$this->request->getVar('localityname');
    $save['slug']=$this->request->getVar('slug');
    
    $uniquename=[
            'localityname' => 'is_unique[aurus_locality.localityname]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Locality already added.');
        return redirect()->to(base_url('admin/locality/'.$cityid));
    }
    else
    {
	$savedata=$this->commonModel->insertData('aurus_locality',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Locality Added.');
          return redirect()->to(base_url('admin/locality/'.$cityid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/locality/'.$cityid));
      }
    }
}


public function deleteLocality()
{
      $deleteId = $this->request->getVar('deleteId');
      $cityid = $this->request->getVar('cityidd');
      $del=$this->commonModel->deleteData('aurus_locality',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Locality deleted.');
          return redirect()->to(base_url('admin/locality/'.$cityid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/locality/'.$cityid));
      }
}

public function localityStatus($st,$locid,$cityid)
{
    $save['status']=$st;
    $update=$this->commonModel->updateData('liv_locality',$save,array('id'=>$locid));
    return redirect()->to(base_url('admin/locality/'.$cityid));
}

// College

public function college($cityid)
{
    $data['alldata'] = $this->commonModel->allFetchd(
        'aurus_college',
        ['cityid' => $cityid]
    );

    $citydet = $this->commonModel->fs(
        'aurus_cities',
        ['id' => $cityid]
    );

    $data['cityid']    = $cityid;
    $data['cityname']  = $citydet->cityname;
    $data['metatitle'] = "Institute in " . $citydet->cityname;

    return view('admin/masters/all-college', $data);
}

public function addCollege()
{
    $data['metatitle'] = 'Add Institute';

    // Get cityid from URL
    $cityid = $this->request->getGet('cityid');

    // Always send cityid
    $data['cityid'] = $cityid ?? '';

    // 🔥 IMPORTANT: define alldata as NULL for ADD page
    $data['alldata'] = null;

    // Amenities
    $data['allamen'] = $this->commonModel->allFetchd(
        'aurus_amenity',
        ['status' => 'Active']
    );

    // City name (safe)
    if (!empty($cityid)) {
        $city = $this->commonModel->fs('aurus_cities', ['id' => $cityid]);
        $data['cityname'] = $city ? $city->cityname : '';
    } else {
        $data['cityname'] = '';
    }

    return view('admin/masters/add-institute', $data);
}


public function createCollege()
{
    $cityid = $this->request->getPost('cityid');

    // FORM FIELD NAMES (MATCH VIEW)
    $name = trim($this->request->getPost('title'));

    // Slug
    $slug = strtolower($this->request->getPost('slug'));
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    $slug = trim($slug, '-');

    // Duplicate check (same city)
    $exists = $this->commonModel->fs('aurus_college', [
        'cityid'      => $cityid,
        'collegename' => $name
    ]);

    if ($exists) {
        session()->setFlashdata('error', 'Institute already exists in this city.');
        return redirect()->back()->withInput();
    }

    // Image upload
    $imageName = null;
    $file = $this->request->getFile('image');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $imageName = $file->getRandomName();
        $file->move('uploads/college', $imageName);
    }

    // Amenities
    $amenities = $this->request->getPost('amen_avb');
    $amenities = $amenities ? implode(',', $amenities) : null;

    // ✅ SAVE ALL FIELDS
    $save = [
        'cityid'           => $cityid,
        'collegename'      => $name,
        'institute_type'   => $this->request->getPost('institute_type'),
        'slug'             => $slug,
        'location'         => $this->request->getPost('location'),
        'distance_from_campus'  => $this->request->getPost('distance_from_campus'), 
        'starting_price'   => $this->request->getPost('starting_price'),
        'amenities'        => $amenities,
        'status'           => 'Active',
        'meta_title'      => $this->request->getVar('meta_title'),
        'meta_desc'  => $this->request->getVar('meta_desc'),
        'meta_keyword'     => $this->request->getVar('meta_keyword')
    ];

    if ($imageName) {
        $save['image'] = $imageName;
    }

    $saved = $this->commonModel->insertData('aurus_college', $save);

    if ($saved) {
        session()->setFlashdata('success', 'Institute added successfully.');
    } else {
        session()->setFlashdata('error', 'Something went wrong.');
    }

    return redirect()->to(base_url('admin/institute/' . $cityid));
}



public function editCollege($id)
{
    // Get institute
    $college = $this->commonModel->fs(
        'aurus_college',
        ['id' => $id]
    );

    if (!$college) {
        session()->setFlashdata('error', 'Institute not found.');
        return redirect()->back();
    }

    // Get city details
    $city = $this->commonModel->fs(
        'aurus_cities',
        ['id' => $college->cityid]
    );

    // Amenities
    $data['allamen'] = $this->commonModel->allFetchd(
        'aurus_amenity',
        ['status' => 'Active']
    );

    $data['alldata']   = $college;
    $data['cityid']    = $college->cityid;
    $data['cityname']  = $city->cityname ?? '';
    $data['metatitle'] = 'Edit Institute';

    return view('admin/masters/edit-institute', $data);
}

public function updateCollege()
{
    $id     = $this->request->getPost('id');
    $cityid = $this->request->getPost('cityid');

    $name = trim($this->request->getPost('title'));

    // Slug
    $slug = strtolower($this->request->getPost('slug'));
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    $slug = trim($slug, '-');

    // Duplicate check (same city, ignore current record)
    $exists = $this->commonModel->fs(
        'aurus_college',
        [
            'cityid'      => $cityid,
            'collegename' => $name,
            'id !='       => $id
        ]
    );

    if ($exists) {
        session()->setFlashdata('error', 'Institute already exists in this city.');
        return redirect()->back()->withInput();
    }

    // Image upload
    $imageName = null;
    $file = $this->request->getFile('image');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $imageName = $file->getRandomName();
        $file->move('uploads/college', $imageName);
    }

    // Amenities
    $amenities = $this->request->getPost('amen_avb');
    $amenities = $amenities ? implode(',', $amenities) : null;

    $save = [
        'collegename'      => $name,
        'slug'             => $slug,
        'institute_type'   => $this->request->getPost('institute_type'),
        'location'         => $this->request->getPost('location'),
        'distance_from_campus'  => $this->request->getPost('distance_from_campus'),
        'starting_price'   => $this->request->getPost('starting_price'),
        'amenities'        => $amenities,
        'meta_title'      => $this->request->getVar('meta_title'),
        'meta_desc'  => $this->request->getVar('meta_desc'),
        'meta_keyword'     => $this->request->getVar('meta_keyword')
    ];

    if ($imageName) {
        $save['image'] = $imageName;
    }

    $updated = $this->commonModel->updateData(
        'aurus_college',
        $save,
        ['id' => $id]
    );

    if ($updated) {
        session()->setFlashdata('success', 'Institute updated successfully.');
    } else {
        session()->setFlashdata('error', 'Nothing changed.');
    }

    return redirect()->to(base_url('admin/institute/' . $cityid));
}

public function deleteCollege()
{
    $deleteId = $this->request->getVar('deleteId');
    $cityid   = $this->request->getVar('cityidd');

    $del = $this->commonModel->deleteData(
        'aurus_college',
        ['id' => $deleteId]
    );

    if ($del) {
        session()->setFlashdata('success', 'Institute deleted.');
    } else {
        session()->setFlashdata('error', 'Something went wrong.');
    }

    return redirect()->to(base_url('admin/institute/' . $cityid));
}

public function collegeStatus($st, $collid, $cityid)
{
    $save['status'] = $st;

    $this->commonModel->updateData(
        'aurus_college',
        $save,
        ['id' => $collid]
    );

    return redirect()->to(base_url('admin/institute/' . $cityid));
}


// Hostels
public function Hostels()
{
    $data['alldata']=$this->commonModel->allFetchd('aurus_hostels');
    $data['metatitle']="All Properties";
    return view('admin/masters/all-hostels', $data);
}

public function addHostel()
{
    
    $data['allcity']=$this->commonModel->allFetch('aurus_cities',array('status'=>'Active'));
    $data['allamen']=$this->commonModel->allFetch('aurus_amenity',array('status'=>'Active'));
    $data['allsub']=$this->commonModel->allFetch('aurus_subscription');
    $data['alltype']=$this->commonModel->allFetch('aurus_hosteltype');
    $data['metatitle']="Add New Property";
    return view('admin/masters/add-hostel', $data);
}

public function createHostel()
{
   $save['hostelname']=$hname=$this->request->getVar('hostelname');
   $save['h_type']=$this->request->getVar('h_type');
   $save['slug']=$this->request->getVar('slug');
   $save['start_price']=$this->request->getVar('start_price');
//   $save['isFeatured']=$this->request->getVar('isFeatured');
   $save['description']=$this->request->getVar('description');
   $save['h_city']=$this->request->getVar('h_city');
   // Travel / Distance info
    $save['travel_time'] = $this->request->getVar('travel_time');

   $save['map_url']=$this->request->getVar('map_url');
   
   $save['h_address']=$this->request->getVar('h_address');
   $save['meta_title']=$this->request->getVar('meta_title');
   $save['meta_keyword']=$this->request->getVar('meta_keyword');
   $save['meta_description']=$this->request->getVar('meta_description');
  
//   $save['hostelcolor']=$this->request->getVar('hostelcolor');
   $save['initials'] = strtoupper(substr($hname, 0, 3));

//   if(empty($save['isFeatured']))
//   {
//       $save['isFeatured']=0;
//   }
   

   $amen_avb=$this->request->getVar('amen_avb');
   $save['amen_avb']=implode(',',$amen_avb);
   
   $h_locality=$this->request->getVar('h_locality');
   $save['h_locality']=implode(',',$h_locality);

   // lImage
	$image = $this->request->getFile('image');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			// Add current date and time to the filename
        $current_datetime = date('Ymd_His');
        $file_name = $current_datetime . '_' . $file_name;

        if ($image->move('./uploads/hostels/', $file_name)) {
            $path = base_url('/uploads/hostels/' . $file_name);
            $save['image'] = $file_name;
        }
		}
	}
	
 
	
	 // Property Tags (comma separated)
        $tagsInput = $this->request->getVar('hostel_tags');

        if (!empty($tagsInput)) {
            $tagsArray = array_filter(array_map('trim', explode(',', $tagsInput)));
            $tagsArray = array_unique($tagsArray);
            $save['hostel_tags'] = implode(',', $tagsArray);
        } else {
            $save['hostel_tags'] = null;
        }


    // 	Gallery
    $images = $this->request->getFiles('gallery');
    
    $uploadedImages = [];
    
    foreach ($images as $image1) {
        foreach ($image1 as $file) {
            if (!empty($file) && $file->isValid() && !$file->hasMoved()) {
                $file_name = $file->getName();
    
                // Add current date and time to the filename
                $current_datetime = date('Ymd_His');
                $file_name = $current_datetime . '_' . $file_name;
    
                if ($file->move('./uploads/hostels/', $file_name)) {
                    $path = base_url('/uploads/hostels/' . $file_name);
                    $uploadedImages[] = $file_name; // Store each file name in an array
                }
            }
        }
    }
    
    // Combine all image names into a comma-separated string
    $save['gallery'] = implode(',', $uploadedImages);


	
	$uniquename=[
            'hostelname' => 'is_unique[aurus_hostels.hostelname]',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Property already added.');
        return redirect()->to(base_url('admin/add-hostel'));
    }
    else
    {
	$savedata=$this->commonModel->insertData('aurus_hostels',$save);
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Property Added.');
          return redirect()->to(base_url('admin/hostel'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-hostel'));
      }
    }
}

public function deleteHostel()
{
      $deleteId = $this->request->getVar('deleteId');
      $del=$this->commonModel->deleteData('aurus_hostels',array('id'=>$deleteId));
      if($del)
      {
          $coll=$this->commonModel->fs('aurus_hostel_college',array('host_id'=>$deleteId));
          if(!empty($coll)){
             $delinv=$this->commonModel->deleteData('aurus_hostel_college',array('host_id'=>$deleteId));
          }
          $occ=$this->commonModel->fs('aurus_hostel_occupancy',array('host_id'=>$deleteId));
          if(!empty($occ)){
             $delinv=$this->commonModel->deleteData('aurus_hostel_occupancy',array('host_id'=>$deleteId));
          }
          $this->session->setFlashdata('success', 'Hostel deleted.');
          return redirect()->to(base_url('admin/hostel'));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel'));
      }
}

public function editHostel($hid)
{
    $data['hosteldet']=$hosteldet=$this->commonModel->fs('aurus_hostels',array('id'=>$hid));
    $data['allcity']=$this->commonModel->allFetch('aurus_cities',array('status'=>'Active'));
    $data['alllocaity']=$this->commonModel->allFetch('aurus_locality',array('cityid'=>$hosteldet->h_city, 'status'=>'Active'));
    $data['allcollege']=$this->commonModel->allFetch('aurus_college',array('cityid'=>$hosteldet->h_city, 'status'=>'Active'));
    $data['allamen']=$this->commonModel->allFetch('aurus_amenity',array('status'=>'Active'));
    $data['alltype']=$this->commonModel->allFetch('aurus_hosteltype');
    $data['metatitle']="Update Property Details";
    return view('admin/masters/edit-hostel', $data);
}

public function updateHostel()
{
   $hostelid=$this->request->getVar('hostelid');
   
    // get gallery
   $hosteldet=$this->commonModel->fs('aurus_hostels',array('id'=>$hostelid));
   $gal=$hosteldet->gallery ?? '';
    
   $save['hostelname']=$this->request->getVar('hostelname');
   $save['h_type']=$this->request->getVar('h_type');
   $save['slug']=$this->request->getVar('slug');
   $save['start_price']=$this->request->getVar('start_price');
   //   $save['isFeatured']=$this->request->getVar('isFeatured');
   $save['description']=$this->request->getVar('description');
   $save['h_city']=$this->request->getVar('h_city');
   $save['h_locality']=$this->request->getVar('h_locality');
   $save['h_address']=$this->request->getVar('h_address');
   $save['meta_title']=$this->request->getVar('meta_title');
   $save['meta_keyword']=$this->request->getVar('meta_keyword');
   $save['meta_description']=$this->request->getVar('meta_description');
   $save['map_url']=$this->request->getVar('map_url');
 
   // Travel / Distance info
$save['travel_time'] = $this->request->getVar('travel_time');

    //   $save['hostelcolor']=$this->request->getVar('hostelcolor');
       $save['status']=$this->request->getVar('status');
    //   if(empty($save['isFeatured']))
    //   {
    //       $save['isFeatured']=0;
    //   }
   
  
   $amen_avb=$this->request->getVar('amen_avb');
   if(!empty($amen_avb)){
        $save['amen_avb']=implode(',',$amen_avb);
   }
   
   $h_locality=$this->request->getVar('h_locality');
   if(!empty($h_locality)){
        $save['h_locality']=implode(',',$h_locality);
   }

   // lImage
	$image = $this->request->getFile('image');
	if(!empty($image)){
		if($image->isValid() && !$image->hasMoved()){
			$file_name = $image->getName();
			// Add current date and time to the filename
        $current_datetime = date('Ymd_His');
        $file_name = $current_datetime . '_' . $file_name;

        if ($image->move('./uploads/hostels/', $file_name)) {
            $path = base_url('/uploads/hostels/' . $file_name);
            $save['image'] = $file_name;
        }
		}
	}
	
    // Property Tags (comma separated)
    $tagsInput = $this->request->getVar('hostel_tags');

    if ($tagsInput !== null) {
        $tagsArray = array_filter(array_map('trim', explode(',', $tagsInput)));
        $tagsArray = array_unique($tagsArray);
        $save['hostel_tags'] = implode(',', $tagsArray);
    }


    // 	Gallery
    $images = $this->request->getFiles('gallery');
    
    $uploadedImages = [];
    
    foreach ($images as $image1) {
        foreach ($image1 as $file) {
            if (!empty($file) && $file->isValid() && !$file->hasMoved()) {
                $file_name = $file->getName();
    
                // Add current date and time to the filename
                $current_datetime = date('Ymd_His');
                $file_name = $current_datetime . '_' . $file_name;
    
                if ($file->move('./uploads/hostels/', $file_name)) {
                    $path = base_url('/uploads/hostels/' . $file_name);
                    $uploadedImages[] = $file_name; // Store each file name in an array
                }
            }
        }
    }
    if(count($uploadedImages)>0)
    {
    // Combine all image names into a comma-separated string
    $uploadedImages1 = implode(',', $uploadedImages);
    if(empty($gal))
    {
        $save['gallery']=$uploadedImages1;
    }
    else
    {
        $save['gallery']=$gal.','.$uploadedImages1;
    }
    }

	
	$uniquename=[
            'hostelname' => 'is_unique[aurus_hostels.hostelname,id,'.$hostelid.']',
        ];
    
    if(!$this->validate($uniquename))
    {
        $this->session->setFlashdata('error', 'Property already added.');
        return redirect()->to(base_url('admin/edit-hostel/'.$hostelid));
    }
    else
    {
	$savedata=$this->commonModel->updateData('aurus_hostels',$save,array('id'=>$hostelid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Property Updated.');
          return redirect()->to(base_url('admin/edit-hostel/'.$hostelid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/edit-hostel/'.$hostelid));
      }
    }
}
public function deleteGalleryImage($count,$hid)
{
    $s=array();
    // get gallery
    $hosteldet=$this->commonModel->fs('aurus_hostels',array('id'=>$hid));
    $gal=$hosteldet->gallery;
    $gal_array=explode(',',$gal);
    unset($gal_array[$count]);
    $gal=implode(',',$gal_array);
    $upd['gallery']=$gal;
    // update
    $update=$this->commonModel->updateData('aurus_hostels',$upd,array('id'=>$hid));
    if($update)
    {
        $s['status']=1;
        $s['msg']='Image deleted';
    }
    else
    {
        $s['status']=0;
        $s['msg']='Error!';
    }
    echo json_encode($s);
    
}
// Inventory
public function inventoryStatus($st,$invid,$hostelid)
{
    $save['block']=$st;
    $save['blockStartDate']='';
    $save['blockEndDate']='';
    $update=$this->commonModel->updateData('liv_inventory',$save,array('id'=>$invid));
    // print_r($update);
    // exit;
    return redirect()->to(base_url('admin/add-inventory/'.$hostelid));
}

public function addInventory($hostelid)
{
    $data['metatitle']='Add Inventory';
    $data['hostelid']=$hostelid;
    $hostels=$this->commonModel->fs('liv_hostels',array('id'=>$hostelid));
    $data['hostelname']=$hostels->hostelname;
    
    // previous Inventory
    $data['previnventory']=$this->commonModel->allFetch('liv_inventory',array('hostel_id'=>$hostelid));
    
    $data['allfloor']=$this->commonModel->allFetch('liv_floors',array('status'=>'Active'));
    $data['allbeds']=$this->commonModel->allFetch('liv_bedtype',array('status'=>'Active'));
    $data['allsharing']=$this->commonModel->allFetch('liv_hostel_occupancy',array('host_id'=>$hostelid));
    
    return view('admin/masters/add-inventory', $data);
}

public function createInventory()
{
    $hid=$this->request->getVar('hostelid');
    $floor=$this->request->getVar('floor');
    $room_no=$this->request->getVar('room_no');
    $sharing=$this->request->getVar('sharing');
    $beds=$this->request->getVar('beds');
    $bed_no=$this->request->getVar('bed_no');
    $rent_amount=$this->request->getVar('rent_amount');
    $rent_amount_onetime=$this->request->getVar('rent_amount_onetime');
    $rent_amount_short=$this->request->getVar('rent_amount_short');
    $ideal=$this->request->getVar('ideal');
    if(!empty($floor) && !empty($room_no) && !empty($sharing) && !empty($beds) && !empty($bed_no) && !empty($rent_amount) && !empty($rent_amount_short))
    {
    for($i=0; $i<count($floor); $i++)
    {
        $save['floor_id']=$floor[$i];
        $save['occ_id']=$sharing[$i];
        $save['room_no']=$room_no[$i];
        $save['bed_id']=$beds[$i];
        $save['bed_no']=$bed_no[$i];
        $save['rent_amount']=$rent_amount[$i];
        $save['rent_amount_short']=$rent_amount_short[$i];
        $save['rent_amount_onetime']=$rent_amount_onetime[$i];
        $save['ideal']=$ideal[$i];
        $save['hostel_id']=$hid;
        $savedata=$this->commonModel->insertData('liv_inventory',$save);
    }
    
    if($savedata)
      {
          $this->session->setFlashdata('success', 'Hostel Inventory Added.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
        
    }
    else
      {
          $this->session->setFlashdata('error', 'Please add inventory.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
}
public function updateInventory()
{
  $hid=$this->request->getVar('hid');  
  $invid=$this->request->getVar('invid');  
  $save['floor_id']=$floor=$this->request->getVar('floor');  
  $save['room_no']=$room_no=$this->request->getVar('room_no');  
  $save['occ_id']=$sharing=$this->request->getVar('occ');  
  $save['bed_id']=$bedtype=$this->request->getVar('bedtype');  
  $save['bed_no']=$bed_no=$this->request->getVar('bed_no');  
  $save['rent_amount']=$rent_amount=$this->request->getVar('rent_amount');
  $save['rent_amount_short']=$rent_amount_short=$this->request->getVar('rent_amount_short');
  $save['rent_amount_onetime']=$rent_amount_onetime=$this->request->getVar('rent_amount_onetime');
  $save['ideal']=$ideal=$this->request->getVar('ideal');
  for($i=0; $i<count($floor); $i++)
    {
        $save['floor_id']=$floor[$i];
        $save['occ_id']=$sharing[$i];
        $save['room_no']=$room_no[$i];
        $save['bed_id']=$bedtype[$i];
        $save['bed_no']=$bed_no[$i];
        $save['rent_amount']=$rent_amount[$i];
        $save['rent_amount_short']=$rent_amount_short[$i];
        $save['rent_amount_onetime']=$rent_amount_onetime[$i];
        $save['ideal']=$ideal[$i];
        $hidd=$hid[$i];
        $invids=$invid[$i];
        $savedata=$this->commonModel->updateData('liv_inventory',$save,array('id'=>$invids));
    }
  if($savedata)
  {
      $this->session->setFlashdata('success', 'Hostel Inventory Updated.');
      return redirect()->to(base_url('admin/add-inventory/'.$hidd));
  }
  else
  {
      $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
      return redirect()->to(base_url('admin/add-inventory/'.$hidd));
  }
}
public function updateInventorySingle()
{
  $hid=$this->request->getVar('hid');  
  $invid=$this->request->getVar('invid');  
  $save['floor_id']=$floor=$this->request->getVar('floor');  
  $save['room_no']=$room_no=$this->request->getVar('room_no');  
  $save['occ_id']=$occ=$this->request->getVar('occ');  
  $save['bed_id']=$bedtype=$this->request->getVar('bedtype');  
  $save['bed_no']=$bed_no=$this->request->getVar('bed_no');  
  $save['rent_amount']=$rent_amount=$this->request->getVar('rent_amount');
  $save['rent_amount_short']=$rent_amount_short=$this->request->getVar('rent_amount_short');
  $save['ideal']=$ideal=$this->request->getVar('ideal');
  
  $savedata=$this->commonModel->updateData('liv_inventory',$save,array('id'=>$invid));
  if($savedata)
  {
      $this->session->setFlashdata('success', 'Hostel Inventory Updated.');
      return redirect()->to(base_url('admin/add-inventory/'.$hid));
  }
  else
  {
      $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
      return redirect()->to(base_url('admin/add-inventory/'.$hid));
  }
}

public function deleteInventory()
{
      $deleteId = $this->request->getVar('deleteId');
      $hid=$this->request->getVar('hid');  
      $del=$this->commonModel->deleteData('liv_inventory',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Inventory deleted.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
}

public function blockInventory()
{
      $deleteId = $this->request->getVar('editId');
      $hid=$this->request->getVar('hid');  
      $upd['block']='1';  
      $upd['blockStartDate']=$sdate=$this->request->getVar('blockStartDate');  
      $upd['blockEndDate']=$edate=$this->request->getVar('blockEndDate');  
      if(!empty($sdate) && !empty($edate))
      {
      $del=$this->commonModel->updateData('liv_inventory',$upd,array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Inventory Blocked.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
      }
      else
      {
          $this->session->setFlashdata('error', 'Select start and end date');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
}

// Hostel College
public function addHostelCollege($hostelid)
{
    $data['metatitle']='Manage Nearby Colleges';
    $data['hostelid']=$hostelid;
    $hostels=$this->commonModel->fs('aurus_hostels',array('id'=>$hostelid));
    $data['hostelname']=$hostels->hostelname;
    $h_city=$hostels->h_city;
    
    $data['allcollege']=$this->commonModel->allFetch('aurus_college',array('cityid'=>$h_city));
    
    // previous college
    $data['prevcollege']=$this->commonModel->allFetch('aurus_hostel_college',array('host_id'=>$hostelid));
    
    return view('admin/masters/add-hostel-college', $data);
}

public function createHostelCollege()
{
    $hid=$this->request->getVar('hostelid');
    $college=$this->request->getVar('college');
    $distance=$this->request->getVar('distance');
    
    if(!empty($college) && !empty($distance))
    {
    for($i=0; $i<count($college); $i++)
    {
        $save['host_id']=$hid;
        $save['coll_id']=$college[$i];
        $save['distance']=$distance[$i];
        $savedata=$this->commonModel->insertData('aurus_hostel_college',$save);
    }
    
    if($savedata)
      {
          $this->session->setFlashdata('success', 'College Added.');
          return redirect()->to(base_url('admin/hostel-college/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-college/'.$hid));
      }
        
    }
    else
      {
          $this->session->setFlashdata('error', 'Please add College.');
          return redirect()->to(base_url('admin/hostel-college/'.$hid));
      }
}


public function updateHostelCollege()
{
  $hid=$this->request->getVar('hid');  
  $invid=$this->request->getVar('invcolid');  
  $save['coll_id']=$this->request->getVar('coll_id');  
  $save['distance']=$this->request->getVar('distance');  
  
  $savedata=$this->commonModel->updateData('aurus_hostel_college',$save,array('id'=>$invid));
  if($savedata)
  {
      $this->session->setFlashdata('success', 'Colleges Updated.');
      return redirect()->to(base_url('admin/hostel-college/'.$hid));
  }
  else
  {
      $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
      return redirect()->to(base_url('admin/hostel-college/'.$hid));
  }
}

public function deleteHostelCollege()
{
      $deleteId = $this->request->getVar('deleteId');
      $hid=$this->request->getVar('hid');  
      $del=$this->commonModel->deleteData('aurus_hostel_college',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'College deleted.');
          return redirect()->to(base_url('admin/hostel-college/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-college/'.$hid));
      }
}

// Hostel Faq
public function addHostelFaq($hostelid)
{
    $data['metatitle']='Manage FAQs';
    $data['hostelid']=$hostelid;
    $hostels=$this->commonModel->fs('liv_hostels',array('id'=>$hostelid));
    $data['hostelname']=$hostels->hostelname;
    
    // previous faq
    $data['prevfaq']=$this->commonModel->allFetch('liv_hostel_faq',array('host_id'=>$hostelid));
    
    return view('admin/masters/add-hostel-faq', $data);
}

public function createHostelFaq()
{
    $hid=$this->request->getVar('hostelid');
    $question=$this->request->getVar('question');
    $answer=$this->request->getVar('answer');
    
    if(!empty($question) && !empty($answer))
    {
    for($i=0; $i<count($question); $i++)
    {
        $save['host_id']=$hid;
        $save['question']=$question[$i];
        $save['answer']=$answer[$i];
        $savedata=$this->commonModel->insertData('liv_hostel_faq',$save);
    }
    
    if($savedata)
      {
          $this->session->setFlashdata('success', 'Faq Added.');
          return redirect()->to(base_url('admin/hostel-faq/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-faq/'.$hid));
      }
        
    }
    else
      {
          $this->session->setFlashdata('error', 'Please add inventory.');
          return redirect()->to(base_url('admin/add-inventory/'.$hid));
      }
}

public function updateHostelFaq()
{
  $hid=$this->request->getVar('hid');  
  $invid=$this->request->getVar('invcolid');  
  $save['question']=$this->request->getVar('que');  
  $save['answer']=$this->request->getVar('ans');  
  
  $savedata=$this->commonModel->updateData('liv_hostel_faq',$save,array('id'=>$invid));
  if($savedata)
  {
      $this->session->setFlashdata('success', 'Faqs Updated.');
      return redirect()->to(base_url('admin/hostel-faq/'.$hid));
  }
  else
  {
      $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
      return redirect()->to(base_url('admin/hostel-faq/'.$hid));
  }
}

public function deleteHostelFaq()
{
      $deleteId = $this->request->getVar('deleteId');
      $hid=$this->request->getVar('hid');  
      $del=$this->commonModel->deleteData('liv_hostel_faq',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Faq deleted.');
          return redirect()->to(base_url('admin/hostel-faq/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-faq/'.$hid));
      }
}

// Hostel Occupancy
public function addHostelOccupancy($hostelid)
{
    $data['metatitle']='Manage Occupancy';
    $data['hostelid']=$hostelid;
    $hostels=$this->commonModel->fs('aurus_hostels',array('id'=>$hostelid));
    $data['hostelname']=$hostels->hostelname;
    $data['allocc']=$this->commonModel->allFetch('aurus_occupancy');
    // previous occupancy
    $data['prevocc']=$this->commonModel->allFetch('aurus_hostel_occupancy',array('host_id'=>$hostelid));
    
    return view('admin/masters/add-hostel-occupancy', $data);
}

public function createHostelOccupancy()
{
    $hid=$this->request->getVar('hostelid');
    $occupancyid=$this->request->getVar('occupancyid');
    $startingp=$this->request->getVar('startingp');
    $shortdesc=$this->request->getVar('shortdesc');
    // $ideal=$this->request->getVar('ideal');
    
    if(!empty($occupancyid) && !empty($startingp))
    {
    for ($i = 0; $i < count($occupancyid); $i++) {
    $save['host_id'] = $hid;
    $save['occupancyid'] = $occupancyid[$i];
    $save['startingp'] = $startingp[$i];
    $save['shortdesc'] = $shortdesc[$i];
    // $save['ideal'] = $ideal[$i];

    // Upload image
    if ($_FILES['image']['error'][$i] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/hostelocc/';
        $tempName = $_FILES['image']['tmp_name'][$i];
        $originalName = $_FILES['image']['name'][$i];
        
        // Generate a random name based on current date and time
        $newName = date('YmdHis') .  '_' . $originalName;

        // Move the uploaded file to the destination directory with the new name
        $uploadPath = $uploadDir . $newName;
        move_uploaded_file($tempName, $uploadPath);

        // Save the file name in the database
        $save['image'] = $newName;
    }

    // Insert data into the database
    $savedata = $this->commonModel->insertData('aurus_hostel_occupancy', $save);
}

    
    if($savedata)
      {
          $this->session->setFlashdata('success', 'Occupancy Added.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
        
    }
    else
      {
          $this->session->setFlashdata('error', 'Please add occupancy.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
}

public function updateHostelOccupancy()
{
   $save['occupancyid']=$this->request->getVar('occid');
   $save['shortdesc']=$this->request->getVar('shortdesc');
   $save['startingp']=$this->request->getVar('startingp');
//   $save['ideal']=$this->request->getVar('ideal');
   $invocid=$this->request->getVar('invocid');
   $hid=$this->request->getVar('hid');
   
   // lImage
	$image = $this->request->getFile('image');
	if ($_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/hostelocc/';
        $tempName = $_FILES['image']['tmp_name'];
        $originalName = $_FILES['image']['name'];
        
        // Generate a random name based on current date and time
        $newName = date('YmdHis') .  '_' . $originalName;

        // Move the uploaded file to the destination directory with the new name
        $uploadPath = $uploadDir . $newName;
        move_uploaded_file($tempName, $uploadPath);

        // Save the file name in the database
        $save['image'] = $newName;
    }
    
	$savedata=$this->commonModel->updateData('aurus_hostel_occupancy',$save,array('id'=>$invocid));
	if($savedata)
      {
          $this->session->setFlashdata('success', 'Occupancy Updated.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
}


public function deleteHostelOccupancy()
{
      $deleteId = $this->request->getVar('deleteId');
      $hid=$this->request->getVar('hid');  
      $del=$this->commonModel->deleteData('aurus_hostel_occupancy',array('id'=>$deleteId));
      if($del)
      {
          $this->session->setFlashdata('success', 'Occupancy deleted.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
      else
      {
          $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
          return redirect()->to(base_url('admin/hostel-occupancy/'.$hid));
      }
}

public function hostelInventory()
{
        $data['seotitle']='Hostel Inventory | Livlit Hostel';
        $data['seodescription']='';
        $data['seokeyword']='';
        $data['allcity']= $this->commonModel->allFetch('liv_cities');
        $data['allhostel']= $this->commonModel->allFetch('liv_hostels',array('status'=>'Active'),'hostelname','asc');
        $data['hostelid']=$this->request->getVar('hostelid');
        return view('frontend/hostel-inventory',$data);
}

// Booked Visit (Reserve / Tour / Callback)
public function hostelVisit()
{
    $data['metatitle'] = "All Booked Visit";

    $db = \Config\Database::connect();

    $data['allEnq'] = $db->table('aurus_landingCallback lc')
        ->select('
            lc.*,
            c.cityname,
            o.occname
        ')
        ->join('aurus_cities c', 'c.id = lc.city', 'left')
        ->join('aurus_occupancy o', 'o.id = lc.occu_id', 'left')
        ->orderBy('lc.id', 'DESC')
        ->get()
        ->getResult();

    return view('admin/masters/book-visit', $data);
}


public function deleteBookedVisit()
{
    $id = $this->request->getPost('deleteId');

    if (!$id) {
        return redirect()->back()->with('error', 'Invalid request');
    }

    $db = \Config\Database::connect();
    $db->table('aurus_landingCallback')->where('id', $id)->delete();

    return redirect()->back()->with('success', 'Booked visit deleted successfully');
}


public function callbackReq(){
    $data['metatitle']="All Callback Requests";
    $data['allEnq']= $this->commonModel->allFetchd('aurus_callback');
    return view('admin/masters/callback-requests',$data);
}

//blog
// public function institute()
// {
//     $data['metatitle'] = 'All Institutes';
//     $data['alldata'] = $this->commonModel->allFetchd('aurus_institute');
//     return view('admin/masters/institute', $data);
// }


// public function addInstitute()
// {
//     $data['metatitle'] = 'Add Institute';

//     $data['cities'] = $this->commonModel->allFetchd(
//         'aurus_cities',
//         ['status' => 'Active']
//     );

//     $data['allamen'] = $this->commonModel->allFetchd(
//         'aurus_amenity',
//         ['status' => 'Active']
//     );

//     return view('admin/masters/add-institute', $data);
// }


// public function createInstitute()
// {
//     $title = trim($this->request->getVar('title'));
//     $slug  = trim($this->request->getVar('slug'));

//     // 🔴 CHECK TITLE EXISTS
//     $titleExists = $this->commonModel->fs(
//         'aurus_institute',
//         ['title' => $title]
//     );

//     if ($titleExists) {
//         return redirect()->back()
//             ->withInput()
//             ->with('error', 'Institute title already exists. Please use a different name.');
//     }

//     // 🔴 CHECK SLUG EXISTS
//     $slugExists = $this->commonModel->fs(
//         'aurus_institute',
//         ['slug' => $slug]
//     );

//     if ($slugExists) {
//         return redirect()->back()
//             ->withInput()
//             ->with('error', 'Slug already exists. Please use a different slug.');
//     }

//     $save = [
//         'title'           => $title,
//         'slug'            => $slug,
//         'institute_type'  => $this->request->getVar('institute_type'),
//         'city_id'         => $this->request->getVar('city_id'),
//         'location'        => $this->request->getVar('location'),
//         'nearby_location' => $this->request->getVar('nearby_location'),
//         'starting_price'  => $this->request->getVar('starting_price'),
//         'amenities'       => implode(',', (array) $this->request->getVar('amen_avb')),
//     ];

//     $this->commonModel->insertData('aurus_institute', $save);

//     return redirect()->to(base_url('admin/institute'))
//         ->with('success', 'Institute Added.');
// }



// public function deleteInstitute()
// {
//     $deleteId = $this->request->getVar('deleteId');

//     $del = $this->commonModel->deleteData(
//         'aurus_institute',
//         ['id' => $deleteId]
//     );

//     if ($del) {
//         session()->setFlashdata('success', 'Institute deleted.');
//     } else {
//         session()->setFlashdata('error', 'Something went wrong.');
//     }

//     return redirect()->to(base_url('admin/institute'));
// }


// public function editInstitute($id)
// {
//     $data['metatitle'] = 'Edit Institute';

//     $data['alldata'] = $this->commonModel->fs(
//         'aurus_institute',
//         ['id' => $id]
//     );

//     $data['cities'] = $this->commonModel->allFetchd(
//         'aurus_cities',
//         ['status' => 'Active']
//     );

//     $data['allamen'] = $this->commonModel->allFetchd(
//         'aurus_amenity',
//         ['status' => 'Active']
//     );

//     return view('admin/masters/edit-institute', $data);
// }


// public function updateInstitute()
// {
//     $id    = $this->request->getVar('id');
//     $title = trim($this->request->getVar('title'));
//     $slug  = trim($this->request->getVar('slug'));

//     // 🔴 CHECK TITLE (IGNORE CURRENT ID)
//     $titleExists = $this->commonModel->fs(
//         'aurus_institute',
//         [
//             'title' => $title,
//             'id !=' => $id
//         ]
//     );

//     if ($titleExists) {
//         return redirect()->back()
//             ->withInput()
//             ->with('error', 'Institute title already exists. Please use a different name.');
//     }

//     // 🔴 CHECK SLUG (IGNORE CURRENT ID)
//     $slugExists = $this->commonModel->fs(
//         'aurus_institute',
//         [
//             'slug' => $slug,
//             'id !=' => $id
//         ]
//     );

//     if ($slugExists) {
//         return redirect()->back()
//             ->withInput()
//             ->with('error', 'Slug already exists. Please use a different slug.');
//     }

//     $save = [
//         'title'           => $title,
//         'slug'            => $slug,
//         'institute_type'  => $this->request->getVar('institute_type'),
//         'city_id'         => $this->request->getVar('city_id'),
//         'location'        => $this->request->getVar('location'),
//         'nearby_location' => $this->request->getVar('nearby_location'),
//         'starting_price'  => $this->request->getVar('starting_price'),
//         'amenities'       => implode(',', (array) $this->request->getVar('amen_avb')),
//     ];

//     $this->commonModel->updateData('aurus_institute', $save, ['id' => $id]);

//     return redirect()->to(base_url('admin/institute'))
//         ->with('success', 'Institute Updated.');
// }



  public function Enquiries()
    {
        $data['alldata']=$this->commonModel->allFetchd('aurus_enquiries');
        $data['metatitle']="All Enquiries";
        return view('admin/enquiries/all', $data);
    }


public function deleteEnquiries(){
    $deleteId = $this->request->getVar('deleteId');
    $del=$this->commonModel->deleteData('aurus_enquiries',array('id'=>$deleteId));
    if($del){
        $this->session->setFlashdata('success', 'Enquiry deleted.');
        return redirect()->to(base_url('admin/enquiries'));
    }else{
        $this->session->setFlashdata('error', 'Something went wrong. Try again later.');
        return redirect()->to(base_url('admin/enquiries'));
    }
}
// ******************END******************************
}
?>