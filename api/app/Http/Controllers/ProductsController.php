<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;
use DB;
class ProductsController extends Controller
{
    //

    public function addproduct(Request $request)
    {
        
        if($request->ajax())
        {
            $products = new products;
            $products->keywords = $request->leavingfrom.'----'.$request->wheretogo; 
            
            $products->sku = $request->vehiclename;  
            $products->quantity = $request->noofpassengers;  
            $products->date_valid_from = date("Y-m-d",strtotime($request->journey_date));           
            $products->code = $request->journey_time;  
            $products->mpn = $request->journeyhours; 
            $products->status = '1';  
            $products->purchase_price = $request->journeyprice;

            $products->save();
    
            return response()->json(['success'=>'Successfully']);
            
        }
    }
    public function fetchrides($searchid=NULL){
        $date = today()->format('Y-m-d');
        $rides=new products;
        $allrides=$rides::where('date_valid_from', '>=', $date)->get();
        return view('pages/search', [
            'rides' => $allrides
            ]);
    }

    public function fetchregions(Request $request)
    {
        if($request->ajax())
        {
          
            $term = $request->term; 
            $regions = DB::table('regions')     
            ->where('OfficeName', 'LIKE', "%{$term}%")        
            ->orderBy('id','asc')
            ->limit(30)
            ->get();
            if(sizeof($regions)>0){
                foreach($regions as $data){
                    $row['value']=htmlentities(stripslashes($data->OfficeName)).','.htmlentities(stripslashes($data->District)).','.htmlentities(stripslashes($data->Pincode)).','.htmlentities(stripslashes($data->StateName));
                        $row['id']=(int)$data->id;
                        $row_set[] = $row;//build an array
                }
            }
           
           
        return response()->json($row_set);
        }
            
    }
    public function fetchstate(Request $request)
    {
        if($request->ajax())
        {
            $latitude= $request->latitude; 
            $longitude= $request->longitude; 

            $search_url = "https://nominatim.openstreetmap.org/search?q=".$latitude.",".$longitude."&format=json";

            $httpOptions = [
                "http" => [
                    "method" => "GET",
                    "header" => "User-Agent: Nominatim-Test"
                ]
            ];
          
            $streamContext = stream_context_create($httpOptions);
            $json = file_get_contents($search_url, false, $streamContext);
            
            //print_r($json);
            //echo "json=" . $json;
             $decoded = json_decode($json, true);
            $fulladdress = $decoded[0]["display_name"];
             $fulladdress2=str_replace(', India','',$fulladdress);
            $explodedvalue=explode(',',$fulladdress2);           
            $endvalue=end($explodedvalue);          
            $fulladdress3=rtrim(str_replace($endvalue,'',$fulladdress2),',');
            $explodedvalue2=explode(',',$fulladdress3);  
            return response()->json(end($explodedvalue2));
        }
            
    }
    
 
}
