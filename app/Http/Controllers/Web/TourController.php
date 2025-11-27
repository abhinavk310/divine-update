<?php

namespace App\Http\Controllers\Web;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Cancellation;
use App\Models\Confirmation;
use App\Models\Exclusion;
use App\Models\Gallery;
use App\Models\Inclusion;
use App\Models\Itinerary;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Thing;
use App\Models\Tour;
use App\Models\Tourdetail;
use App\Models\TourForm;
use App\Models\Trip;
use Illuminate\Http\Request;

class TourController extends Controller
{
    function list($id)
    {
        $pack = Package::findOrFail($id);
        $data = Tour::where('package_id', $id)->whereStatus(1)->latest()->get();
        return view('web.tour-grid', compact('pack', 'data'));
    }

    function grid()
    {
        $data = Tour::whereStatus(1)->oldest()->get();
        return view('web.tour-grid', compact('data'));
    }

    function details($id)
    {
        $data = Tour::findOrFail($id);
        $details = Tourdetail::where('tour_id', $id)->first();
        $itinerary = Itinerary::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $trip = Trip::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $inclusion = Inclusion::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $exclusion = Exclusion::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $confirmation = Confirmation::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $cancellation = Cancellation::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $thing = Thing::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $test = Testimonial::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $test = Testimonial::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $gallery = Gallery::where('tour_id', $id)->orderBy('id', 'asc')->get();
        $similar_treks = Tour::where('package_id', $data->package_id)->where('id', '!=', $id)->whereStatus(1)->latest()->get();
        return view('web.tour-det', compact('data', 'details', 'itinerary', 'trip', 'inclusion', 'exclusion', 'confirmation', 'cancellation', 'thing', 'test', 'gallery', 'similar_treks'));
    }


    public function submit(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'pname' => 'required|string|max:100',
            'date' => 'nullable|string',
            'adult' => 'required|string|max:100',
            'children' => 'required|string|max:100',
            'book' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'mobile' => 'required|numeric|digits:10',
            'message' => 'nullable|string',
        ]);


        $new_contact = new TourForm();
        $new_contact->pname = $request->pname;
        $new_contact->date = $request->date;
        $new_contact->adult = $request->adult;
        $new_contact->children = $request->children;
        $new_contact->book = $request->book;
        $new_contact->name = $request->name;
        $new_contact->email = $request->email;
        $new_contact->mobile = $request->phone;
        $new_contact->message = $request->message;
        $new_contact->save();
        return back()->with('message', 'Thank You for submitting the form');
    }






//     public function categoryGrid($category)
// {
//     // Normalize URL string (replace dashes with spaces, '&' with 'and', etc.)
//     $input = strtolower(
//         str_replace(
//             ['-', '&', ',', '  '],
//             [' ', 'and', '', ' '],
//             $category
//         )
//     );
//     $input = preg_replace('/\s+/', ' ', trim($input)); // remove extra spaces

//     // Fetch matching package by normalized name
//     $package = \App\Models\Package::get()->first(function ($item) use ($input) {
//         $normalized = strtolower(
//             str_replace(
//                 ['&', ',', '  '],
//                 ['and', '', ' '],
//                 $item->name
//             )
//         );
//         $normalized = preg_replace('/\s+/', ' ', trim($normalized));
//         return $normalized === $input;
//     });

//     if (!$package) {
//         abort(404, "Package not found for category: " . $category);
//     }

//     $data = \App\Models\Tour::where('package_id', $package->id)
//         ->where('status', 1)
//         ->latest()
//         ->get();

//     return view('web.tour-grid', compact('package', 'data'));
// }

// public function categoryGrid($category)
// {
//     // Normalize URL (convert slug into plain words)
//     $input = strtolower(
//         str_replace(['-', '_'], ' ', $category)
//     );
//     $input = preg_replace('/\s+/', ' ', trim($input));

//     // Find the package by matching normalized DB name
//     $package = \App\Models\Package::get()->first(function ($item) use ($input) {
//         // Normalize DB name for comparison
//         $normalized = strtolower($item->name);

//         // Convert & → space, remove commas
//         $normalized = str_replace(['&', ',', '  '], [' ', '', ' '], $normalized);
//         $normalized = preg_replace('/\s+/', ' ', trim($normalized));

//         return $normalized === $input;
//     });

//     if (!$package) {
//         abort(404, "Package not found for category: " . $category);
//     }

//     $data = \App\Models\Tour::where('package_id', $package->id)
//         ->where('status', 1)
//         ->latest()
//         ->get();

//     return view('web.tour-grid', compact('package', 'data'));
// }


public function categoryGrid($category)
{
	// Normalize input slug to tokens
	$normalizedInput = strtolower(str_replace(['-', '_', '&', ','], [' ', ' ', ' ', ''], $category));
	$normalizedInput = preg_replace('/\s+/', ' ', trim($normalizedInput));
	$inputTokens = array_values(array_filter(explode(' ', $normalizedInput)));

	// Optional explicit mappings for edge cases
	$slugMap = [
		'assam-meghalaya-arunachal' => 'Assam, Meghalaya & Arunachal Pradesh',
		'assam-meghalaya' => 'Assam & Meghalaya',
		'meghalaya-arunachal-pradesh' => 'Meghalaya & Arunachal Pradesh',
		'assam-arunachal-pradesh' => 'Assam & Arunachal Pradesh',   
		'arunachal-pradesh' => 'Arunachal Pradesh', 
	];

	$packageQuery = \App\Models\Package::query(); 

	// 1) Try explicit map match first
	if (isset($slugMap[$category])) {
		$mappedName = $slugMap[$category];
		$package = $packageQuery->whereRaw('LOWER(name) = ?', [strtolower($mappedName)])->first();
		if ($package) {
			$data = \App\Models\Tour::where('package_id', $package->id)
				->where('status', 1)
				->latest()
				->get();
			return view('web.tour-grid', compact('package', 'data'));
		}
	}

	// 2) Fallback to token-based matching (input tokens should be subset of package name tokens)
	$packages = \App\Models\Package::all();
	$bestMatch = null;
	$bestMatchScore = -1;

	foreach ($packages as $pkg) {
		$normalizedName = strtolower(str_replace(['&', ',', '-'], [' ', '', ' '], $pkg->name));
		$normalizedName = preg_replace('/\s+/', ' ', trim($normalizedName));
		$nameTokens = array_values(array_filter(explode(' ', $normalizedName)));

		// score = number of input tokens present in name
		$intersect = array_intersect($inputTokens, $nameTokens);
		$score = count($intersect);

		// require at least half of input tokens to match to avoid false positives
		if ($score > 0 && $score >= ceil(count($inputTokens) / 2)) {
			if ($score > $bestMatchScore) {
				$bestMatch = $pkg;
				$bestMatchScore = $score;
			}
		}
	}

	if (!$bestMatch) {
		abort(404, 'Package not found for category: ' . $category);
	}

	$package = $bestMatch;
	$data = \App\Models\Tour::where('package_id', $package->id)
		->where('status', 1)
		->latest()
		->get();

	return view('web.tour-grid', compact('package', 'data'));
}








public function gridById($id)
{
    $tour = Tour::findOrFail($id);

    // If you want to show list of tours under same package
    $pack = Package::findOrFail($tour->package_id);
    $data = Tour::where('package_id', $tour->package_id)
                ->whereStatus(1)
                ->latest()
                ->get();

    return view('web.tour-grid', compact('pack', 'data'));
}


}
