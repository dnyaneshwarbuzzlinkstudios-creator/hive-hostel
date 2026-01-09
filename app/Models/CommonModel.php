<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{

	public function insertData($table,$data=array())
	{
      $query = $this->db->table($table);
	  $result = $query->insert($data);
      return  $this->db->insertID();
	}

	public function updateData($table,$data =array(),$condition= array())
	{
			$query = $this->db->table($table);
			return  $query->update($data, $condition);
		 
	}

	public function deleteData($table,$condition =array())
	{
			$query= $this->db->table($table);
			return  $query->delete($condition);  
	}
	
	// fetch single record
	public function fs($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->getWhere($condition)->getrow();
	}

	public function fs_desc($table,$condition= array(),$column = 'id',$sort_order = 'desc')
	{
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition)->getrow();
	}

	public function allFetch($table,$condition= array(),$column = 'id',$sort_order = 'asc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult();
	}
    public function allFetchd($table,$condition= array(),$column = 'id',$sort_order = 'desc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult();
		
	}
    public function all_fetch_array($table,$condition= array(),$column = 'id',$sort_order = 'asc',$limit = NULL,$offset = NULL)
	{		
		$query= $this->db->table($table);
		return $query->orderBy($column,$sort_order)->getWhere($condition,$limit,$offset)->getResult('array');
		
	}

	public function allCount($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->where($condition)->countAllResults();
		
	}
		public function all_fetcharray($table,$condition= array(),$limit = NULL,$offset = NULL)
	{
		$query= $this->db->table($table);

		return $query->getWhere($condition,$limit,$offset)->getResultArray();
		
	}
	
	public function all_fetch_grp($table,$condition= array(),$col = NULL)
	{
		$query = $this->db->table($table);
		$query->select('*');
		$query->groupBy($col);
		return $query->getWhere($condition)->getResult();
		 
	}

		public function fsarray($table,$condition= array())
	{
		$query= $this->db->table($table);
		return $query->getWhere($condition)->getRowArray();
		
	}
// Helper function for base64 URL encoding
public function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($input) {
    $remainder = strlen($input) % 4;
    if ($remainder) {
        $padlen = 4 - $remainder;
        $input .= str_repeat('=', $padlen);
    }
    return base64_decode(strtr($input, '-_', '+/'));
}

function decodeJWT($jwt) {
    // Split the JWT into its three parts
    list($headerEncoded, $payloadEncoded, $signatureEncoded) = explode('.', $jwt);

    // Decode the header and payload
    $header = $this->base64UrlDecode($headerEncoded);
    $payload = $this->base64UrlDecode($payloadEncoded);

    // Convert the decoded strings to JSON objects
    $header = json_decode($header, true);
    $payload = json_decode($payload, true);

    return array(
        'header' => $header,
        'payload' => $payload,
        'signature' => $signatureEncoded
    );
}

// JWT END
// CONVERT PRICE
public	function  convertPrice($price){
  $ectualPrice ='';
  
  ///// money format 
  
        $decimal = (string)($price - floor($price));
        $money = floor($price);
        $length = strlen($money);
        $delimiter = '';
        $money = strrev($money);

        for($i=0;$i<$length;$i++){
            if(( $i==3 || ($i>3 && ($i-1)%2==0) )&& $i!=$length){
                $delimiter .=',';
            }
            $delimiter .=$money[$i];
        }

        $result = strrev($delimiter);
        $decimal = preg_replace("/0\./i", ".", $decimal);
        $decimal = substr($decimal, 0, 3);

        if( $decimal != '0'){
            $result = $result.$decimal;
        }
        
        return $result;

}
public function allDataFilter($table, $condition = array(), $column = 'id', $sort_order = 'asc', $limit = NULL, $offset = NULL)
{
    // Start query
    $query = $this->db->table($table);

    // Apply conditions dynamically
    if (isset($condition['gender']) && $condition['gender'] !== null) {
        $query->where('h_type', $condition['gender']);  // Assuming gender is stored in 'h_type'
    }

    if (isset($condition['locality']) && $condition['locality'] !== null) {
        $localities = explode(',', $condition['locality']); // Split the comma-separated list

        // If there's only one locality, use simple LIKE (without groupStart)
        if (count($localities) == 1) {
            $query->groupStart()
                  ->like('h_locality', "$localities[0],%")  // Match at the start
                  ->orLike('h_locality', "%,$localities[0],%")  // Match in the middle
                  ->orLike('h_locality', "%,$localities[0]")  // Match at the end
                  ->orWhere('h_locality', $localities[0])  // Match if it's the only value
                  ->groupEnd();
        } else {
            // Apply FIND_IN_SET for multiple localities
            foreach ($localities as $locality) {
                $query->groupStart()
                      ->like('h_locality', "$locality,%")  // Match at the start
                      ->orLike('h_locality', "%,$locality,%")  // Match in the middle
                      ->orLike('h_locality', "%,$locality")  // Match at the end
                      ->groupEnd();
            }
        }
    }

    // Apply any additional conditions from the $condition array (excluding gender and locality)
    foreach ($condition as $field => $value) {
        if ($field !== 'gender' && $field !== 'locality') {  // Skip 'gender' and 'locality' to avoid overwriting
            $query->where($field, $value);
        }
    }

    // Apply sorting, limit, and offset
    if ($limit !== null) {
        $query->limit($limit);
    }

    if ($offset !== null) {
        $query->offset($offset);
    }

    // Execute query and return results
    return $query->orderBy($column, $sort_order)
                 ->get()
                 ->getResult();
}




public function allFetchdFilterLocality($table, $condition = [], $column = 'id', $sort_order = 'desc', $limit = 0, $offset = 0)
{
    // Start with dynamic table name
    $builder = $this->db->table($table);
    
    // Loop through conditions
    foreach ($condition as $key => $value) {
        if ($key == 'h_locality') {
            // Use FIND_IN_SET for the 'h_locality' field
            $builder->where("FIND_IN_SET('$value', h_locality) >", 0, false);
        } else {
            // Regular where clause for other conditions
            $builder->where($key, $value);
        }
    }

    // Apply sorting
    $builder->orderBy($column, $sort_order);

    // Apply limit and offset if provided
    if ($limit > 0) {
        $builder->limit($limit, $offset > 0 ? $offset : 0);
    }

    // Execute query and return the results
    $query = $builder->get();
    return $query->getResult();
}



// CONVERT PRICE
//end here
}
