<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use PayPal\Api\Amount;
use PayPal\Api\Details;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;

class PayPalController extends Controller
{
    // checkout for paypal
    // see: http://paypal.github.io/PayPal-PHP-SDK/sample/doc/payments/CreatePaymentUsingPayPal.html
    public function paypalCheckoutBegin(Request $request)
    {
        // setup api context for verification
        $apiContext = new \PayPal\Rest\ApiContext(
          new \PayPal\Auth\OAuthTokenCredential(
            config('app.paypal_client_id'),
            config('app.paypal_client_secret'))
        );

        // Create new payer and method
        $payer = new Payer();
        $payer->setPaymentMethod("paypal");

        // Set redirect urls
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(route('user.account'))
                     ->setCancelUrl(route('editor.order-map'));

        // Set payment amount
        $amount = new Amount();
        $amount->setCurrency("USD")
          ->setTotal(10);

        // Set transaction object
        $transaction = new Transaction();
        $transaction->setAmount($amount)
          ->setDescription("Thank you for shopping at Maps4Print");

        // Create the full payment object
        $payment = new Payment();
        $payment->setIntent('sale')
          ->setPayer($payer)
          ->setRedirectUrls($redirectUrls)
          ->setTransactions(array($transaction));

        // Create payment with valid API context
        try {
          $payment->create($apiContext);

          // Get PayPal redirect URL and redirect user
          $approvalUrl = $payment->getApprovalLink();

          // REDIRECT USER TO $approvalUrl
        } catch (PayPal\Exception\PayPalConnectionException $ex) {
          dd($ex);
        } catch (Exception $ex) {
          dd($ex);
        }

        return $payment;
    }

    // checkout for paypal
    public function paypalCheckoutDone(Request $request)
    {
        // todo: the paypal form should be in the request 
        return redirect(route('user.account'));
    }
}
