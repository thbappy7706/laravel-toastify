<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Toastify\Laravel\Facades\Toastify;

class ExampleController extends Controller
{
    /**
     * Example 1: Basic Success Toast
     */
    public function basicSuccess()
    {
        Toastify::success('User created successfully!');
        
        return redirect()->back();
    }

    /**
     * Example 2: Error Toast with Custom Duration
     */
    public function customError()
    {
        Toastify::error('Failed to process request!', [
            'autoClose' => 8000,
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 3: Warning Toast at Different Position
     */
    public function positionedWarning()
    {
        Toastify::warning('Please verify your email address!', [
            'position' => 'bottom-center',
            'transition' => 'slide',
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 4: Info Toast with Zoom Animation
     */
    public function infoWithZoom()
    {
        Toastify::info('New features available!', [
            'transition' => 'zoom',
            'autoClose' => 3000,
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 5: Multiple Toasts
     */
    public function multipleToasts()
    {
        Toastify::success('Item added to cart!');
        Toastify::info('Free shipping on orders over $50!');
        Toastify::warning('Only 2 items left in stock!');
        
        return redirect()->back();
    }

    /**
     * Example 6: Non-dismissible Toast
     */
    public function persistentToast()
    {
        Toastify::warning('Your session will expire soon!', [
            'autoClose' => false,
            'closeButton' => true,
            'draggable' => false,
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 7: RTL Toast
     */
    public function rtlToast()
    {
        Toastify::success('تم الحفظ بنجاح!', [
            'rtl' => true,
            'position' => 'top-left',
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 8: Toast without Progress Bar
     */
    public function noProgressBar()
    {
        Toastify::default('Simple notification', [
            'hideProgressBar' => true,
            'transition' => 'flip',
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 9: Quick Toast (1 second)
     */
    public function quickToast()
    {
        Toastify::success('Copied to clipboard!', [
            'autoClose' => 1000,
            'hideProgressBar' => true,
        ]);
        
        return redirect()->back();
    }

    /**
     * Example 10: Long-lasting Toast (10 seconds)
     */
    public function longToast()
    {
        Toastify::info('Please read this important message carefully. It contains crucial information about your account.', [
            'autoClose' => 10000,
            'position' => 'bottom-right',
        ]);
        
        return redirect()->back();
    }
}
