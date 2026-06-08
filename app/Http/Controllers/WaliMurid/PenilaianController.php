<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    /**
     * Redirect to the integrated child development page.
     */
    public function index(Request $request)
    {
        return redirect()->route('wali-murid.anak.index', $request->query());
    }
}
