<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Barcode;
class BarcodeController extends Controller
{
    public function fetchScans() {
        return  Barcode::orderBy('created_at','desc')->take(10)->get();        
    }
    public function fetchAllScans() {
        return  Barcode::orderBy('created_at','desc')->get();        
    }
    
    public function sendAndFetchScan(Request $request) {

        if (!empty($barcode)) {
            $sjekkBarCode = Scan::where('barcode',$barcode)
            ->with('cd')
            ->with('book')
            ->first();
            if ($sjekkBarCode) {
                return response()->json(["error" => "Strekkoden `$barcode` finnes allerede i systemet."]);
            } else {
                $scan = new Scan();
                $scan->barcode = $barcode;
                if (Auth::user()) { $scan->scanned_by = Auth::user()->name; } else {
                    $scan->scanned_by = "backend";
                }
                $scan->save();
                $outScan = $scan;
                $scans = Scan::orderBy('created_at','DESC')->take(15)->get();
                return response()->json(["ok" => $scans]);
            }

          }
        // return ;

    }

    public function sendBarcode(Request $request) {

        $barcode = $request->barcode;
        $user = $request->user['name'];

        $bc = new Barcode();

        $bc->barcode = $barcode;
        $bc->scanned_by = $user;
        $bc->save();

        $all_barcodes = Barcode::orderBy('created_at','desc')->take(10)->get();        

        return response()->json(["ok" => $all_barcodes]);
        }

}