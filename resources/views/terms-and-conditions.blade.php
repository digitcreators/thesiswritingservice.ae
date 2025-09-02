@extends('layouts.web')
@section('title', 'Terms and Conditions - Thesis Writing Services UAE')
@section('description', 'At Thesis Writing Services UAE, our student-friendly revision policy ensures satisfaction. Explore how our process supports your academic success.')
@section('canonical', config('app.url') . Request::path())
@section('content')

<style>
    .ma-styling{
        list-style-type: disc;
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }
     ul {
    list-style: circle;
}
</style>
<section >
    <div class="container-fluid py-5 px-3">
        <div class="content-wrapper lg:px-20">
            <h1 style="color: var(--color-primary);" class="text-3xl font-bold mb-4 text-center">
                Terms & Conditions
                        </h1>
            <p class="mb-4 fw-normal pt-4">
                Welcome to ThesisWritingServices.ae. By accessing or using our website, you agree to be bound by these Terms and Conditions. Please read them carefully before using our services. If you do not agree with any part of these terms, please refrain from using our website.
                       </p>

            <p class="mb-4 fw-normal">
                Throughout this document:
                        </p>
            <p class="mb-4 fw-normal">
                "Website" refers to ThesisWritingServices.ae.
                                    </p>
            <p class="mb-4 fw-normal">
                "Customer" refers to any individual who purchases or uses our services.
                        </p>
            <p class="mb-4 fw-normal">
                "Company" refers to ThesisWritingServices.ae, the entity providing writing and research services.
                        </p>
            <p class="mb-4 fw-normal">
                "Product" refers to any written content or material delivered to the customer.
                       </p>  
          
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Order Placement</h2>

            <ul>
                <li class="mx-4 mb-2 fw-normal pt-3">
                    Customers are required to provide complete and accurate instructions when placing an order.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                    We will only begin working on your assignment after receiving full payment and clear guidelines.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                    It is the customer’s responsibility to review these Terms and Conditions before confirming an order.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   Any revision requests after the delivery must align with the original instructions provided during the order placement.
                </li>
            </ul>
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Product Usage</h2>

            <ul>
                <li class="mx-4 mb-2 fw-normal pt-3">
                   All products provided by ThesisWritingServices.ae are for reference and research purposes only.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   Customers must not submit our work as their own. The provided content is intended to serve as a model, guideline, or example.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                    If the product is used in academic or professional work, the customer must provide proper citations and references.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   The company holds no liability for any consequences arising from the misuse of the product.
                </li>
            </ul>
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Payment Terms</h2>

            <ul>
                <li class="mx-4 mb-2 fw-normal pt-3">
                   All payments must be made in full at the time of placing the order.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   We offer multiple payment methods, including PayPal, credit/debit cards, and other secure online payment gateways.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                    The customer is responsible for ensuring the accuracy of their payment details
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   In case of payment failure or delay, the order will not be processed until the payment is successfully completed.
                </li>
            </ul>
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Limitation of Liability</h2>
            <p class="mb-2 fw-normal">
                ThesisWritingServices.ae shall not be held liable for any direct, indirect, incidental, or consequential damages resulting from:
            </p>
            <ul>
                <li class="mx-4 mb-2 fw-normal pt-3">
                   Misuse of the delivered product.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                  Misinterpretation of the content.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   Delays caused by unforeseen circumstances.
                </li>
                <p class="mb-2 fw-normal">
                The company is not responsible for any outcomes (academic, professional, or personal) arising from the customer’s use of our services.
                </p>
                <p class="mb-2 fw-normal">
                   Our liability is limited to the amount paid by the customer for the specific service.
                </p>
            </ul>
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Copyright Policy</h2>

            <ul>
                <li class="mx-4 mb-2 fw-normal pt-3">
                   All products delivered to customers remain the intellectual property of ThesisWritingServices.ae until payment is received in full.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                   Once payment is made, customers are granted the right to use the product for reference purposes only.
                </li>
                <li class="mx-4 mb-2 fw-normal">
                    Customers are not allowed to resell, publish, or distribute the delivered material in any form.
                </li>
            </ul>
            <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Changes to Terms and Conditions
                          </h2>
            
               <p class="mb-4 fw-normal">
                ThesisWritingServices.ae reserves the right to modify or update these Terms and Conditions at any time without prior notice. It is the customer’s responsibility to regularly review this page for updates. Continued use of our website and services after modifications implies acceptance of the updated terms.
                                 </p>
           
               <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Applicable Law</h2>
            
               <p class="mb-4 fw-normal">
                These Terms and Conditions are governed by the laws of the United Arab Emirates. Any disputes arising from the use of this website or its services will be subject to the jurisdiction of UAE courts.</p>
            
              <h2 style="color: var(--color-primary);" class="text-3xl font-medium mb-4 pt-6">
                Contact Us</h2>
            
               <p class="mb-4 fw-normal">
                   If you have any questions or concerns regarding these Terms and Conditions, please reach out to us at:</p>
                <p class="mb-4 fw-normal">
                Email: info@thesiswritingservices.ae
                </p>
                <p class="mb-4 fw-normal">
                Phone: +971522505702
                </p>
                <p class="mb-4 fw-normal">
                Website: www.thesiswritingservices.ae
                </p>

        </div><!--.content-wrapper-->
    </div>
</section>


@endsection