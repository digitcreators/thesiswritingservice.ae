@extends('layouts.web')
@section('title', 'Pricing Plan - Affordable Assignment Writing Services')
@section('description', 'Discover the most competitive pricing for high-quality assignment writing services. Transparent costs with no hidden fees at AssignmentsHelp.ie.')
@section('canonical', config('app.url') . Request::path())
@section('content')
<style>
    .border {
        background: #dbecfeb8;
    }
    .pricing-form .box .deadline, .pricing-form .box .h3 {
        border-bottom: 2px solid var(--color-primary);
        padding-bottom: 5px;
    }
    .pricing-form .box {
        background: white;
        border: 2px solid var(--color-primary);
        border-radius: 7px;
    }
    .pricing-form .box .h3 {
        background-color: var(--color-primary);
        color:white;
        font-size: 25px;
        padding: 5px;
        border-radius: 5px;
    }
    .pricing-form .box .deadline .h4 {
        color: var(--color-secondary);
        display: inline;
        font-size: 20px;
        padding: 0 6px;
    }
    .pricing-form .box .box-inner {
        padding: 5px 15px;
    }
    .pricing-form .box p {
        font-size: 14px;
    }
    .row.no-gutters.box-inner:hover {
        background: var(--color-primary);
        margin: 0px;
        padding-left: 5px;
        padding-right: 5px;
    }
    .row.no-gutters.box-inner:hover p {
        color: white;
    }
</style>
<section class="pricing-form">
    <div class="container-fluid py-5 px-5">
        <div class="content-wrapper">
            <h1 style="color: #182E47;" class="text-3xl font-medium mb-4 text-center">
                Pricing
            </h1>
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                        <div class="box">
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <p class="h3 text-center">Undergraduate</p></div>
                            </div>
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 pb-2">
                                    <div class="deadline"><span class="h4"> Deadline <span class="h4 float-end">Price</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 20 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 8 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 15 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 10 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 10 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 12 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 8 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 14 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 7 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 15 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 5 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 16 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 4 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 17 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 3 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 18 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 48 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 19 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 24 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 21 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 12 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 23 </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                        <div class="box">
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <p class="h3 text-center">Masters</p>
                                </div>
                            </div>
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 pb-2">
                                    <div class="deadline"><span class="h4"> Deadline <span class="h4 float-end">Price</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 20 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 10 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 15 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 12 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 10 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 14 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 8 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 16 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 7 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 18 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 5 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 19 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 4 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 20 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 3 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 21 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 48 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 22 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 24 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 24 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 12 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 26 </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                        <div class="box">
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <p class="h3 text-center">PHD</p>
                                </div>
                            </div>
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 pb-2">
                                    <div class="deadline"><span class="h4"> Deadline <span class="h4 float-end">Price</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 20 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 11 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 15 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 13 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 10 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 15 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 8 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 17 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 7 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 19 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 5 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 20 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 4 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 21 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 3 Days </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 22 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 48 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 23 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 24 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 25 </p>
                                </div>
                            </div>
                            <div class="row no-gutters box-inner">
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p> 12 Hours </p>
                                </div>
                                <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="text-end"> € 27 </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--.content-wrapper-->
    </div>
</section>


@endsection