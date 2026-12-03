<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Models\Property;
use App\Models\Location;
use App\Models\SitePage;
use App\Models\Testimonial;

use App\Models\ThemePreset;
use App\Models\Faq;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Models\PropertyEnquiry;
use App\Models\LocationEnquiry;
use App\Models\AdminNotification;
use App\Mail\EnquiryReceivedMail;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{

    public function __construct()
    {
        $settings = Setting::first();

        $theme_id = $settings->theme_id;
        $theme = ThemePreset::first();  

        $settings->site_logo = $theme->logo;
        
        $locations = Location::where('status',1 )->get();
        $pages = SitePage::where('status',1 )->get();
        $testimonials = Testimonial::where('status',1 )->latest()->get();

        View::share([
            'settings' => $settings,
            'locations' => $locations,
            'pages' => $pages,
            'testimonials' => $testimonials
        ]);
    }


    public function sitemap()
    {
        $locations = Location::where('status', 1)
            ->get();

        $site_pages = SitePage::where('status', 1)->where('slug', '!=', 'about')
            ->latest()
            ->get();

        return response()
            ->view('frontend.sitemap', compact('locations', 'site_pages'))
            ->header('Content-Type', 'application/xml');
    }


    public function index(Request $request)
    {
        // Fetch properties for homepage
        $properties = Property::with([
                'images',
                'features',
                'propertyType'
            ])
            ->where('status', 1)
            ->where('availability_status', 'available')
            ->latest()
            ->paginate(12);

        // Featured properties
        $featuredProperties = Property::with([
                'images',
                'features',
                'propertyType'
            ])
            ->where('status', 1)
            ->where('availability_status', 'available')
            ->where('featured', 1)
            ->latest()
            ->take(6)
            ->get();

        $groupedLocations = Location::orderBy('name')
            ->get()
            ->groupBy('category');

        // dd($groupedLocations);exit;

        return view('frontend.index', compact(
            'properties',
            'featuredProperties',
            'groupedLocations'
        ));
    }

    public function about(Request $request){
        $about_page = Sitepage::where('status',1 )->where('slug', 'about')->first();
        return view('frontend.about', compact('about_page'));
    }


    // public function properties(Request $request, $slug)
    // {
    //     $query = Property::with([
    //             'images',
    //             'features',
    //             'propertyType',
    //             'getlocation'
    //         ])
    //         ->where('status', 1)
    //         ->where('listing_type', $slug)
    //         ->where('availability_status', 'available');

    //     // Location Filter
    //     if ($request->filled('location')) {
    //         $query->whereHas('getlocation', function ($q) use ($request) {
    //             $q->where('locations.name', $request->location);
    //         });
    //     }

    //     // Property Type Filter
    //     if ($request->filled('type')) {
    //         if ($request->type === 'sale') {
    //             $query->whereIn('listing_type', ['sale', 'sale_and_rent']);
    //         } elseif ($request->type === 'rent') {
    //             $query->whereIn('listing_type', ['rent', 'sale_and_rent']);
    //         }
    //     }

    //     // Budget Filter
    //     if ($request->filled('budget')) {
    //         switch ($request->budget) {
    //             case 'below_30':
    //                 $query->where('price', '<', 3000000);
    //                 break;

    //             case '30_50':
    //                 $query->whereBetween('price', [3000000, 5000000]);
    //                 break;

    //             case '50_90':
    //                 $query->whereBetween('price', [5000000, 9000000]);
    //                 break;

    //             case 'above_90':
    //                 $query->where('price', '>', 9000000);
    //                 break;
    //         }
    //     }

    //     $properties = $query->latest()->paginate(6)->withQueryString();
    //     $groupedLocations = Location::orderBy('name')
    //         ->get()
    //         ->groupBy('category');

    //     return view('frontend.properties.index', compact('properties', 'groupedLocations', 'slug'));
    // }


    
    public function properties(Request $request, $slug)
    {
        // Validate listing type
        if (!in_array($slug, ['sale', 'purchase', 'rent'])) {
            abort(404);
        }

        $locations = Location::where('status', 1)
            ->whereJsonContains('listing_for', $slug)
            ->with('category')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.locations', compact(
            'locations',
            'slug'
        ));
    }


    public function resolveSlug($slug)
    {
        // First check location
        $location = Location::where('slug', $slug)->first();

        if ($location) {
            return $this->location($slug);
        }

        // Then check site page

        if ($slug != 'home') {
            # code...
            $page = SitePage::where('slug', $slug)->where('status', 1)->first();
    
            if ($page) {
    
                $settings = Setting::first();    
                $page->image = $settings->site_image ?? null;

                return view('frontend.page', compact('page'));
            }
        }

        abort(404);
    }




    public function location($slug){

        $location = Location::where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();

        return view('frontend.location', compact('location'));
    }


    public function page(Request $request, $slug){
        $page = SitePage::where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();

        return view('frontend.page', compact('page'));


    }

    public function properties_show($listing_type ,$slug){
        $property = Property::with([
            'images',
            'features',
            'propertyType',
            'getlocation'
        ])->where('listing_type', $listing_type)->where('slug', $slug)->first();


        // dd($property);exit;

        // return response()->json([
        //     'data' => $property
        // ]);



        return view('frontend.properties.show', compact('property', 'slug'));
    }

    public function contact(Request $request)
    {
        $num1 = random_int(1, 20);
        $num2 = random_int(1, 20);

        // Store both numbers in session
        session([
            'contact_captcha_num1' => $num1,
            'contact_captcha_num2' => $num2,
        ]);

        $faqs = Faq::where('status', 1)->get();

        return view('frontend.contact', compact('faqs', 'num1', 'num2'));
    }



    public function captcha()
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        $captcha = '';

        for ($i = 0; $i < 6; $i++) {
            $captcha .= $characters[random_int(0, strlen($characters) - 1)];
        }

        // Store answer in session, not in frontend
        session(['contact_captcha' => $captcha]);

        $width = 190;
        $height = 65;

        $image = imagecreatetruecolor($width, $height);

        $background = imagecolorallocate($image, 245, 247, 250);
        imagefill($image, 0, 0, $background);

        // Random noise dots
        for ($i = 0; $i < 100; $i++) {
            $color = imagecolorallocate(
                $image,
                random_int(150, 220),
                random_int(150, 220),
                random_int(150, 220)
            );

            imagesetpixel(
                $image,
                random_int(0, $width - 1),
                random_int(0, $height - 1),
                $color
            );
        }

        // Horizontal, vertical and diagonal interference lines
        for ($i = 0; $i < 14; $i++) {
            $color = imagecolorallocate(
                $image,
                random_int(80, 180),
                random_int(80, 180),
                random_int(80, 180)
            );

            imagesetthickness($image, random_int(1, 2));

            $x1 = random_int(0, $width - 1);
            $y1 = random_int(0, $height - 1);
            $x2 = random_int(0, $width - 1);
            $y2 = random_int(0, $height - 1);

            imageline($image, $x1, $y1, $x2, $y2, $color);
        }

        // Draw CAPTCHA characters
        for ($i = 0; $i < strlen($captcha); $i++) {

            $color = imagecolorallocate(
                $image,
                random_int(10, 80),
                random_int(10, 80),
                random_int(50, 130)
            );

            imagestring(
                $image,
                5,
                15 + ($i * 27),
                random_int(20, 35),
                $captcha[$i],
                $color
            );
        }

        imagesetthickness($image, 1);

        ob_start();
        imagepng($image);
        $output = ob_get_clean();

        imagedestroy($image);

        return response($output, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }



    public function store(Request $request)
    {

        $num1 = session('contact_captcha_num1');
        $num2 = session('contact_captcha_num2');

        $expectedCaptcha = ($num1 !== null && $num2 !== null)
            ? (string) ($num1 + $num2)
            : '';

        $enteredCaptcha = trim((string) $request->input('captcha', ''));

        if (
            $expectedCaptcha === '' ||
            !hash_equals($expectedCaptcha, $enteredCaptcha)
        ) {
            session()->forget([
                'contact_captcha_num1',
                'contact_captcha_num2',
            ]);

            return response()->json([
                'status' => false,
                'errors' => [
                    'captcha' => ['Incorrect CAPTCHA. Please try again.']
                ]
            ], 422);
        }

        


        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'required|string|max:20',
            'help'    => 'required|string|max:255',
            'message' => 'nullable|string|min:10',
            'agree'   => 'accepted',
        ]);

        $entry = DB::transaction(function () use ($validated) {

            $entry = Enquiry::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'] ?? '---',
                'phone'    => $validated['phone'] ?? null,
                'help'     => $validated['help'],
                'message'  => $validated['message'] ?? '---',
                'status'   => 'pending',
                'approval' => false,
            ]);
    
            // 4. Create admin notification
            AdminNotification::create([
                'type'    => 'enquiry',
                'title'   => 'New Property Enquiry',
                'message' => $entry->name . ' submitted a new enquiry.',
                'data'    => [
                    'enquiry_id' => $entry->id,
                    'name'       => $entry->name,
                    'email'      => $entry->email,
                    'phone'      => $entry->phone,
                    'help'        => $entry->help,
                    'url'         => '/admin/enquiries/',
                ],
            ]);
    
            return $entry;
        });

        // CAPTCHA correct - clear session
        session()->forget([
            'contact_captcha_num1',
            'contact_captcha_num2',
        ]);

        $settings = Setting::first();
        $admin_email = $settings->contact_email;

        try {
            Mail::to($admin_email)
                ->send(new EnquiryReceivedMail($entry));
    
        } catch (\Throwable $e) {
    
            Log::error('Enquiry email sending failed', [
                'enquiry_id' => $entry->id,
                'error'      => $e->getMessage(),
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Thank you! Your enquiry has been submitted successfully.',
        ]);
    }

    public function property_store(Request $request)
    {
        // Honeypot: bots fill this hidden field. Pretend success, save nothing.
        if ($request->filled('website')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been submitted.',
            ]);
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'email'   => ['nullable', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        PropertyEnquiry::create($validated + [
            'property_id' => $request->id,
            'ip_address'  => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your enquiry has been submitted. Our team will contact you soon.',
        ]);
    }


    public function location_store(Request $request){
        if ($request->filled('website')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been submitted.',
            ]);
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'email'   => ['nullable', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        LocationEnquiry::create($validated + [
            'location_id' => $request->id,
            'ip_address'  => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your enquiry has been submitted. Our team will contact you soon.',
        ]);
    }
}
