<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Session;
use Stripe;
class StripePaymentController extends Controller
{

    /**

     * success response method.

     *

     * @return \Illuminate\Http\Response

     */

    public function stripe()

    {

        return view('stripe');

    }

    

    /**

     * success response method.

     *

     * @return \Illuminate\Http\Response

     */

    public function stripePost(Request $request)

    {

        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));


          $customer = \Stripe\Customer::create([
        'name' => $request->customer_name,
        'email' => $request->email,
        'address' => [
            'line1'       => $request->address_line1,
            'city'        => $request->city,
            'state'       => $request->state,
            'postal_code' => $request->postal_code,
            'country'     => $request->country_code, // MUST BE NON-INDIA ISO CODE
        ],
    ]);

         $intent = \Stripe\PaymentIntent::create([
        'amount' => 100 * 100,
        'currency' => 'usd', // MUST be NON-INR for exports
        'customer' => $customer->id,
        'payment_method' => $request->stripeToken,
        'confirm' => true,
        'description' => 'Export payment for services', // REQUIRED

        'automatic_payment_methods' => [
            'enabled' => true,
            'allow_redirects' => 'never'
        ]
    ]);

      

        Session::flash('success', 'Payment successful!');

        return back();

    }

   function  stripeSuccess()
   {
    return view('stripe-post');
   }

}