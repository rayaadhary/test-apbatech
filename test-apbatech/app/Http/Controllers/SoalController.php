<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\Terbilang;

class SoalController extends Controller
{
    public function sortArray(Request $request)
    {
        $array1 = [2, 5, 8, 9];
        $array2 = [1, 2, 3, 4, 5, 6, 7];
        $array3 = []; // Array kosong untuk menampung hasil

        foreach ($array2 as $value) {
            // Jika nilai dari array2 tidak ada di array1, tambahkan ke array3
            if (!in_array($value, $array1)) {
                $array3[] = $value;
            }
        }

        // Hasil array3 akan menjadi [1, 3, 4, 6, 7]
        return response()->json(["sorted_array" => $array3]);
    }

    public function terbilang(Request $request)
    {
        $number = $request->input("number");
        $terbilang = terbilang($number ?? 0) . " Rupiah";
        return response()->json(["terbilang" => $terbilang]);
    }

    public function cleaningCharacter(Request $request)
    {
        $string_encoded = "PT.AbadI*perKASa@BeRsAmA-DIGItAL#SolUTiONs";

        // 1. Ganti simbol dengan spasi (kecuali titik)
        $string_cleaned = preg_replace("/[*@#]/", " ", $string_encoded);

        // 2. Ganti tanda hubung dengan spasi
        $string_cleaned = str_replace("-", " ", $string_cleaned);

        // 3. Hapus spasi berlebih dan titik di akhir (jika ada)
        $string_cleaned = trim(preg_replace("/\s+/", " ", $string_cleaned));

        // 4. Kapitalisasi huruf awal setiap kata
        $final_string = ucwords(strtolower($string_cleaned));

        // Hasil: "Pt. Abadi Perkasa Bersama Digital Solutions"
        // Jika ingin "PT." tetap kapital semua:
        $final_string_pt_kapital = preg_replace(
            "/^Pt\./",
            "PT.",
            $final_string,
        );

        return response()->json(["cleaned_text" => $final_string_pt_kapital]); // Output: PT. Abadi Perkasa Bersama Digital Solutions
    }
}
