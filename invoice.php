<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/functions.php";
redirect("/modules/invoices/create.php");
?>
<!DOCTYPE html>
<html lang="en">

  <head>

    
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-94RVVM6B3L"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', "G-94RVVM6B3L");
</script>
<!-- /Google tag (gtag.js) -->
    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "a8pgo2cj6x");
</script>


    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW">

    <meta name="google" content="nopagereadaloud">

    <meta property="og:image" content="https://assets.invoicehome.com/assets/invoicehome-logo-4ee1266465652e01a9b0efda885a2f0abd8603008e02b6bcc502785427f1816d.png">

    <title>100 - New Invoice - Invoice Home</title>
<meta name="description" content="Create and download professional PDF invoices in seconds with the invoice template gallery, send invoices via email, get paid by card." />	
    
<link rel="icon" type="image/png" href="https://assets.invoicehome.com/favicon-usd.png">

    <meta name="csrf-param" content="authenticity_token" />
<meta name="csrf-token" content="IevSH-vl1jFaJqZ4g6HV8BJ1ta3oimVUkrTv6KsxD3EX-_Me6-mKtdESrbrfgeqDQwNWqwbL0FlTO9YIfy5uXg" />
    

    <link rel="stylesheet" href="https://assets.invoicehome.com/assets/application-a5272ae73c7207f5ceecc565515c04a67c17009b66a35a0d41109bc2bd5c03aa.css" media="all" />
    <link rel="stylesheet" href="https://assets.invoicehome.com/assets/themes/light-0cb279bd6f4c702f0db1188fa31041d62349fb6ff464b5489b283aaf6b8b8c5e.css" media="all" />

    
	
			<script src="https://js.hcaptcha.com/1/api.js?recaptchacompat=off"></script>
		


  </head>

  <body class="invoicehome">

    

    





    <nav class="navbar navbar-expand-md navbar-light">
  <div class="container-fluid">
    <a class="navbar-brand p-0" href="/" rel="nofollow">
      <span><img alt="Invoice Home" class="" src="https://assets.invoicehome.com/assets/invoicehome-logo-4ee1266465652e01a9b0efda885a2f0abd8603008e02b6bcc502785427f1816d.png" width="165" height="30" /></span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse p-0 justify-content-end" id="navbarSupportedContent">
      <ul class="navbar-nav pt-1 m-0 list-unstyled flex-row">
        <li class="mx-3 nav-item">




            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?ref=">


              <img style="width: 40px; height: 40px;" alt="EN" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/US.png" />
</a>


            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?locale=es&amp;ref=">


              <img style="width: 30px; height: 30px;" alt="ES" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/ES.png" />
</a>


            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?locale=fr&amp;ref=">


              <img style="width: 30px; height: 30px;" alt="FR" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/FR.png" />
</a>


            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?locale=de&amp;ref=">


              <img style="width: 30px; height: 30px;" alt="DE" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/DE.png" />
</a>


            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?locale=it&amp;ref=">


              <img style="width: 30px; height: 30px;" alt="IT" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/IT.png" />
</a>


            <a class="text-decoration-none" rel="nofollow" href="/invoices/194911634/edit?locale=pt&amp;ref=">


              <img style="width: 30px; height: 30px;" alt="PT" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/40/PT.png" />
</a>


        </li>

          <li class="mx-3 nav-item">
            <a class="btn me-2 btn-bootstrap-yellow" href="/signin" rel='nofollow'>
              Sign In
            </a>
          </li>

      </ul>

    </div>

  </div>

</nav>


    <div class="container-xl">

      <div class="row pb-4">

        <div class="col-lg-10 col-md-11 mx-auto">

          <div class="text-center">
            <h1 class="fs-2 my-4">New Invoice</h1>
          </div>

          <div class="text-center m-4 fs-6 semibold no-underline-links link-underline-on-hover lh-lg background-font-color">

	<a class="text-decoration-none" rel="nofollow" href="/invoice/new?as=194911634">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width='38' height='38' class='icon-add'>
        <!--!Font Awesome Pro v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2026 Fonticons, Inc.-->
        <path d="M320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM296 408L296 344L232 344C218.7 344 208 333.3 208 320C208 306.7 218.7 296 232 296L296 296L296 232C296 218.7 306.7 208 320 208C333.3 208 344 218.7 344 232L344 296L408 296C421.3 296 432 306.7 432 320C432 333.3 421.3 344 408 344L344 344L344 408C344 421.3 333.3 432 320 432C306.7 432 296 421.3 296 408z"/>
    </svg>
</a>
	

	
	<span id='switch-to-invoice' class="acts-as-link text-muted">Invoice</span>
    <span class="mx-1">·</span> 
	<span id='switch-to-tax-invoice' class="acts-as-link ">Tax Invoice</span>
    <span class="mx-1">·</span>
	<span id='switch-to-proforma-invoice' class="acts-as-link ">Proforma Invoice</span>
    <span class="mx-1">·</span>
	<span id='switch-to-receipt' class="acts-as-link ">Receipt</span>
    <span class="mx-1">·</span>
	<span id='switch-to-sales-receipt' class="acts-as-link ">Sales Receipt</span>
	<span class="mx-1">·</span>
    <span id='switch-to-cash-receipt' class="acts-as-link ">Cash Receipt</span>
	
	<br>

	<span id='switch-to-quote' class="acts-as-link ">Quote</span>
  <span class="mx-1">·</span>
	
		<span id='switch-to-estimate' class="acts-as-link ">Estimate</span>
		<span class="mx-1">·</span>
	
	<span id='switch-to-credit-memo' class="acts-as-link ">Credit Memo</span>
	<span class="mx-1">·</span>
	
		<span id='switch-to-credit-note' class="acts-as-link ">Credit Note</span>
		<span class="mx-1">·</span>

	<span id='switch-to-purchase-order' class="acts-as-link ">Purchase Order</span>
	<span class="mx-1">·</span>

	<span id='switch-to-delivery-note' class="acts-as-link ">Delivery Note</span>	
	
</div>

          <div class="px-4">
            







    <div class="guest-tabs">
        <ul class="nav nav-tabs">

    
    <li class="nav-item"><a rel="nofollow" id="change-invoice-type-to-basic" aria-current="page" class="nav-link ">Basic Form</a></li>

  
    <li class="nav-item" style="white-space: nowrap;"><a rel="nofollow" id="change-invoice-type-to-advanced" aria-current="page" class="nav-link active">Advanced Form - <span class='fw-bold'>Due Date, Ship To, Qty</span></a></li>	



  
</ul>

    </div>

    <div class="p-4 guest-page">
        
        <form class="edit_invoice" id="invoice-form" action="/invoices/194911634" accept-charset="UTF-8" data-remote="true" method="post"><input type="hidden" name="_method" value="patch" /><input type="hidden" name="authenticity_token" value="VWyqnTjgcThGmxj1vvAgIBu4PYYRq8Vt2Dfam8ssMHkS0gshNtNLwmKz7bewLToz5Qp3_ooqbiY4RDOuOfUL6Q" />

	<input type="hidden" name="invoice[invoice_type]" id="invoice_type" value="ADVANCED" />

	<input type="hidden" name="redirect_page" id="redirect_page" value="" />

	<input type="hidden" name="save_clicked" id="save_clicked" value="" />

	<input type="hidden" name="ref" id="ref" value="" />

	<input type="hidden" name="business_id" id="business_id" />

	<input type="hidden" name="last_updated_item_id" id="last_updated_item_id" value="" />
	<input type="hidden" name="last_updated_object_id" id="last_updated_object_id" value="" />

	<div class="row">

		<div class="col-8">
			<label for="invoice_from" class="form-label"><i class="fa fa-user icon"></i>&nbsp;&nbsp;From</label>
			<textarea class="form-control form-control-sm" placeholder="Your Company or Name
Address" rows="5" style="height: 8em;" tabindex="1" maxlength="5000" name="invoice[from]" id="invoice_from">
</textarea>
		</div>

		<div class="col-4 col-md-3 offset-md-1">
			<div id="logo" class="mt-2 position-relative">
	
	<br>


		<input type="hidden" name="invoice[logo_id]" id="invoice_logo_id" />

				<button type="button" class="show-modal-logo btn btn-info p-4 btn-sm w-100">
					Select Logo
					<br>
					<img src="https://assets.invoicehome.com/all-logos.png" width="16" height="16" />
					<br>
					Logo Gallery
				</button>


</div>
		</div>

	</div>


	<div class="row my-3">

		<div class="col-8">
			<label for="invoice_billing" class="form-label"><i class="fa fa-female icon"></i><i class="fa fa-male icon"></i>&nbsp;&nbsp;Bill To</label>
			<textarea class="form-control form-control-sm" placeholder="Your customer&#39;s billing address" rows="5" style="height: 8em;" tabindex="2" maxlength="5000" name="invoice[billing]" id="invoice_billing">
</textarea>
		</div>

		<div class="col-4 col-md-3 offset-md-1">

			<label for="invoice_number" class="form-label"><i class="fa fa-search icon"></i>&nbsp;Invoice #</label>
			<input class="form-control form-control-sm" placeholder="Invoice Number" tabindex="4" maxlength="100" size="100" type="text" value="100" name="invoice[number]" id="invoice_number" /><br/>

			<label for="invoice_date_issued_string" class="form-label">Invoice Date</label>
			<input class="form-control form-control-sm datepicker" placeholder="dd/mm/yy" tabindex="5" maxlength="100" autocomplete="off" size="100" type="text" value="06/04/2026" name="invoice[date_issued_string]" id="invoice_date_issued_string" />

		</div>

	</div>


	<div class="row">

		<div class="col-8">
			<label for="invoice_shipping" class="form-label"><i class="fa fa-plane icon"></i>&nbsp;&nbsp;Ship To</label>
			<textarea class="form-control form-control-sm" placeholder="Your customer&#39;s shipping address (optional)" rows="5" style="height: 8em;" tabindex="3" maxlength="5000" name="invoice[shipping]" id="invoice_shipping">
</textarea>
		</div>

		<div class="col-4 col-md-3 offset-md-1">

			<label for="invoice_po_number" class="form-label">P.O.#</label>
			<input class="form-control form-control-sm" placeholder="Purchase Order (optional)" tabindex="6" maxlength="100" size="100" type="text" name="invoice[po_number]" id="invoice_po_number" /><br/>

			<label for="invoice_due_date_string" class="form-label">Due Date</label>
			<input class="form-control form-control-sm datepicker" placeholder="dd/mm/yy (optional)" tabindex="7" maxlength="100" autocomplete="off" size="100" type="text" value="21/04/2026" name="invoice[due_date_string]" id="invoice_due_date_string" />

		</div>

	</div>

	<hr>

	<div class="row">

			<div class="col-2 form-label">
				Qty
			</div>

			<div class="col-3 form-label">
				Description
			</div>

			<div class="col-2 form-label">
				Unit Price
			</div>

			<div class="col-2 form-label">
				Amount
			</div>

			<div class="col-2 form-label">
				Tax
			</div>

			<div class="col-1"></div>

	</div>

	
<div id="items">


		<input type="hidden" name="invoice[items_attributes][0][id]" id="invoice_items_attributes_0_id" value="362828023" />

		<div class="row mb-3" id='row_item_362828023'>

			<div class="col-2 form-group">
				<input type="text" name="invoice[items_attributes][0][quantity]" id="invoice_items_attributes_0_quantity" value="1.0" placeholder="Qty" class="form-control form-control-sm quantity" tabindex="362828023" maxlength="100" />
			</div>

			<div class="col-3 form-group">
				<textarea name="invoice[items_attributes][0][description]" id="invoice_items_attributes_0_description" placeholder="Description" class="form-control form-control-sm description" rows="2" tabindex="362828023" maxlength="5000">
</textarea>
			</div>

			<div class="col-2 form-group">
				<input type="text" name="invoice[items_attributes][0][price]" id="invoice_items_attributes_0_price" value="0.0" placeholder="Unit Price" class="form-control form-control-sm price" tabindex="362828023" maxlength="100" />
			</div>

			<div class="col-2 form-group">
				<input type="text" name="invoice[items_attributes][0][amount]" id="invoice_items_attributes_0_amount" value="0.0" placeholder="Amount" class="form-control form-control-sm amount" tabindex="362828023" maxlength="100" />
			</div>


			<div class="col-2 form-group">

				<input type="hidden" name="invoice[items_attributes][0][tax_rate_id]" id="invoice_items_attributes_0_tax_rate_id" />

				<input type="hidden" name="invoice[items_attributes][0][tax_rate_id_2]" id="invoice_items_attributes_0_tax_rate_id_2" />

				<button type="button" id="invoice_items_attributes_0_tax_rate_name" class="btn btn-info btn-sm show-modal tax-rate-name w-100" data-index="0" data-item-id="362828023" data-locale="en">Add a Tax</button>

			</div>

			<div class="col-1 form-group text-nowrap" style="margin-top: 7px;">
				
				<input type="hidden" name="invoice[items_attributes][0][_destroy]" id="invoice_items_attributes_0__destroy" />


				<i class="fas fa-times-circle delete-item acts-as-link text-danger fs-5" title="Delete Item"></i>

			</div>

		</div>


</div>




	<div class="row">


		<div class="col-12">
			<button name="button" type="button" class="btn btn-info btn-sm w-100" id="add-item">Add New Item</button>
		</div>


</div>

	
<div id="total">

		
		<div class="row mt-4">
			<div class="col-6 col-md-3 offset-md-6 fs-6 fw-bold">Subtotal</div>
			<div class="col-6 col-md-3 text-end fs-6 fw-bold">0.00</div>
		</div>	
		

			
	<div class="row my-4">
		
		<div class="col-6 col-md-3 offset-md-6 fs-5 fw-bold">
				TOTAL <a class='currency-formats show-modal-currency-format text-decoration-dotted' title="Change Currency &amp; Formatting" data-toggle="tooltip" data-placement="top">BDT&nbsp;<sup style="font-size: 50%; top: -.7em;">Edit</sup></a>
		</div>
		
		<input type="hidden" name="invoice[currency]" id="invoice_currency" value="BDT" />
				
		<input type="hidden" name="invoice[currency_format]" id="invoice_currency_format" value="%s %n" />
		
		<div class="col-6 col-md-3 text-end fs-5 fw-bold">
					
				<a class='currency-formats show-modal-currency-format dotted text-decoration-dotted' title="Change Currency &amp; Formatting" data-toggle="tooltip" data-placement="left">
					৳ 0.00
				</a>
				
		</div>

	</div>
				
</div>


	<div class="row">
		<div class="col-8">

			<label for="invoice_footer_1" class="form-label me-1"><i class="fas fa-pencil-alt icon"></i></label>
			
			<a class="show-footer-label-modal text-decoration-dotted form-label">
				<span id="footer_label">
	Terms &amp; Conditions	
</span>&nbsp;<sup style="font-size: 10px; top: -.5em; font-weight: 700;">Edit</sup>
			</a>

			<textarea class="form-control form-control-sm" placeholder="Optional" rows="5" style="height: 8em;" tabindex="-1" maxlength="5000" name="invoice[footer_1]" id="invoice_footer_1">
Payment is due within 15 days</textarea>
		
		</div>

		<div class="col-4 col-md-3 offset-md-1">
			<div id="signature" class="mt-2 position-relative">
	
	<br>

	<input type="hidden" name="invoice[signature_id]" id="invoice_signature_id" />

		<button type="button" class="show-modal-signature btn btn-info btn-sm w-100" style="padding: 1.7rem !important;">
			Add Your Signature
			<br>
			<i class="fas fa-signature fs-5 icon-signature py-2"></i>
		</button>

</div>

		</div>
	</div>

</form>
<div class="modal" tabindex="-1" id="tax-rates-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			
			<div class="modal-header">
				<h6 class="modal-title">Add a Tax</h6>
				<button type="button" class="btn-close choose-last-tax" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			
			<div class="modal-body">

				<div id="tax-rates">
				</div>

				<div id="new-tax-rate">
				</div>

			</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<input type="hidden" name="target-item" id="target-item" value="" />
<input type="hidden" name="choose-last-tax" id="choose-last-tax" value="" />


<div class="modal" tabindex="-1" id="logoModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			
			<div class="modal-header">
				<h6 class="modal-title">Select Logo</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			
			<div class="modal-body">
				
<ul class="nav nav-tabs" role="tablist">

  <li class="nav-item" role="presentation">
    <a class="nav-link active" id="cliparts-tab" data-bs-toggle="tab" href="#cliparts" role="tab" aria-controls="cliparts" aria-selected="true"><i class="fa fa-fw fa-image icon-clipart me-1"></i>Clipart</a>
  </li>

  <li class="nav-item" role="presentation">
    <a class="nav-link" id="people-tab" data-bs-toggle="tab" href="#people" role="tab" aria-controls="people" aria-selected="false"><i class="fa fa-fw fa-user-md icon-people me-1"></i>People</a>
  </li>
  
  <li class="nav-item" role="presentation">
    <a class="nav-link" id="jobs-tab" data-bs-toggle="tab" href="#jobs" role="tab" aria-controls="jobs" aria-selected="false"><i class="fa fa-fw fa-paint-brush icon-jobs me-1"></i>Jobs</a>
  </li>

  <li class="nav-item" role="presentation">
    <a class="nav-link " id="your-logo-tab" data-bs-toggle="tab" href="#your_logo" role="tab" aria-controls="your_logo" aria-selected="false"><i class="fa fa-fw fa-save me-1"></i>Your Logo</a>
  </li>

</ul>

<div class="tab-content">

	<div class="tab-pane show active" id="cliparts" role="tabpanel" aria-labelledby="cliparts-tab">
		<div id="cliparts_list">

	<br>
				
	<div class="row text-end">
		
	<div class="col">
		Filter by Color
	
		<a class="text-decoration-none mx-1" title="All" data-remote="true" href="/logos">
			<img class="" style="position: relative; top: -2px;" src="https://assets.invoicehome.com/all-colors-selected.png" width="18" height="18" />
</a>	

			<a class="text-decoration-none mx-1" title="Black &amp; White" data-remote="true" href="/logos?color_id=7">
				<i class="fa fa-circle fa-lg" style="color: black"></i>
</a>

			<a class="text-decoration-none mx-1" title="Red" data-remote="true" href="/logos?color_id=1">
				<i class="fa fa-circle fa-lg" style="color: rgb(204,61,59)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Beige" data-remote="true" href="/logos?color_id=8">
				<i class="fa fa-circle fa-lg" style="color: rgb(226,144,0)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Yellow" data-remote="true" href="/logos?color_id=5">
				<i class="fa fa-circle fa-lg" style="color: rgb(253, 205,0)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Orange" data-remote="true" href="/logos?color_id=6">
				<i class="fa fa-circle fa-lg" style="color: rgb(255,128,53)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Blue" data-remote="true" href="/logos?color_id=2">
				<i class="fa fa-circle fa-lg" style="color: rgb(54,116,197)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Light Blue" data-remote="true" href="/logos?color_id=3">
				<i class="fa fa-circle fa-lg" style="color: rgb(79,178,218)"></i>
</a>

			<a class="text-decoration-none mx-1" title="Green" data-remote="true" href="/logos?color_id=4">
				<i class="fa fa-circle fa-lg" style="color: rgb(80,175,58)"></i>
</a>
	</div>
			
</div>
	
	<div class="justify-content-center pagination m-3">
		<div role="navigation" aria-label="Pagination" class="pagination"><span class="previous_page disabled" aria-label="Previous page">&#8592; Previous</span> <a class="next_page" aria-label="Next page" rel="next" data-remote="true" href="/logos?id=194911634&amp;page=2&amp;ref=">Next →</a></div>
	</div>

	<div class="row">
	
		
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="960" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/960/thumb_centered/Logo_Caffee_Yellow_Handrawn.png?timestamp=1436617985&amp;Expires=1775476109&amp;Signature=LNWbcdFX0e3S1LEUendtDMshogZUi5xrNyKgSHMkHjcyGRwGjplBlPQxax-lu9pZI3n7SrcCv-EzXK-x7WCo3WaN~eY6df5o7RKRztEwuGE7NpRlSidn2oplTNHCapA7NtuPHfnolMm~773Wwmj~v3vXr6olpbTFMVuCZiBzcOj-zwPQXRH4wG6NNY2xErlNq1eqnT6vxO8r7Jzp9Wjv251j10tf7G7ErVjsoytLJhJBSqryoy-SUgUnvMTimZhzYf1ndl3v6ebGIguKdzJzJjVuz49C6PE7SUN2hcQn-OtJ02umIcPmQYyx5GeK35J2ux~A2LbDevjvMDqCyv3oaA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="960">Coffee Yellow Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="844" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/844/thumb_centered/Logo_handrawn_Gardener_green.png?timestamp=1436617980&amp;Expires=1775476109&amp;Signature=SsqbVHF-D5cJDb-XtorIEPoGsfiwlP6TmU6BsJKCWZ8sE82z1WP9Tkf0ENI~1AcCaeVoPm4OqFi3KfDjF2ooEkkOMju1uNa1QS4ZHywSjLZgoDPBVy0tOCPdDR6366CVKvYlKeCboBakWZK5Rh9mlRt5YaIWkno1QJxMouKZOMvOPspPsv~WVSrOHJ~czi~H~ZZ6hDtGMYxLQYdvv0NrOW0HcousBDmtu0ONypuvZ~1V7jU96T1xj9jj7yBHDTOOepp56apukX~TeKKCSsv8E3ynz5k62Kdx61ahju-cUJ7D~aeqThxwjZZMPUao01FRKFWOsTAT7spLWdv2ufNGMg__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="844">Gardener Green Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="918" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/918/thumb_centered/Logo_handrawn_Healthmedical_red.png?timestamp=1436617954&amp;Expires=1775476109&amp;Signature=e-oQCkRWI2WufklSrQdhyNrVi47fjLNmrylAJPhFM6PnIHFK8tsejPJ3R7VkwKXHT-yf3pj2gH14-0f4luglY3Cl2UUl1nmPAsaizykT6OXZqRkwVsCH8VL9mJvLdQ9f0b3KKxVckhhe4cwFKK~kK~qwiL8599JIfz-sqC6jC3sBNgcF7JjqeK3o6aBJ7ETVC0EINUG2pufP-X4-RtfjvxcIT1~5YCi9GrwBMLbZX3imXQ9vKW02hbQj6fMnGn4JzU4nqonfspeyZakaS4Kh9igsLgEYFj8RuiqsILgRLSpwVJzHFCxIoEZPoeJx~CbVLTWWkdJEKSU~D52zGfrtLQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="918">Health Red Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="176" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/176/thumb_centered/Logo_HairBeauty_red.png?timestamp=1436617925&amp;Expires=1775476109&amp;Signature=PY2owYT2l~1bOfFkGxD0HREdBmcJ1D4kBsTE2rQBNe19bryiUDS-s6RDRyjvKn674wE5Zpxo8blteCw6obOm5vqIpVN-uSeYmfQkSTazJ~rHteOvmjl5edNxcz3y~7MnZjCC-Nu9Kq4mRkZXEMJYrCD~sSKT3n4vmk7jdl4v2bPdiDsxajioF1xSsiAzIiuq2H5Afjlb78r7LRbfGjHPccowSOpS3oi7v0ABCIeZi9QicuRWgvYeel4lxDQtaAiHum78FtaThDPGyuLVUO3gSz5l09Ja-OSj0NOt1zIuPOCAMb8Pz-IF3y4bq2wNCB31fMcDOEBMb4pQT1oLMVzdgw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="176">Hair Beauty Red</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="876" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/876/thumb_centered/Logo_handrawn_Repair-man_light-blue.png?timestamp=1400510778&amp;Expires=1775476109&amp;Signature=KFR9xzMHcrDsSnApsXFMkXTgp5R-bj5NI~H4ne5to~mwuFOCOoR5YkJMtG8GD8GXflUn68hKWTqP2w0UOBTfBTnweC0~SNwb6RUQ-VHH9onCi3vTjo2izRFkFWNoeopCpLjbgg0JaO8PDncplOcWZIu1ZZEY6uviUD9a-WWswGdNsioZNT4LQ8BPGaraqXoW0hdRM6VBodfQ~xmASQ0y65PMTkINQe3gW-Gn1eBKsAXlrObjKM9B~ZHHtvQ-qtcEECh~gNQ6TklxU5FgT2UUrsNssY996gfRcEB-cOKSq4R7w2jWbE7XVX5F54DG3e0a3ksmMkZj9Ba-GrTT8OtYhA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="876">Repair Man Light Blue Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="1155" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/001/155/thumb_centered/Logo_Analyst_Green.png?timestamp=1400510778&amp;Expires=1775476109&amp;Signature=Ztrhf1VD1Lj-4n9a0Bu8sGbTNvbghFKIWvwF0JjxXOMepf9qRtagtVQvSniSkgrJFHskdlx9peFFj0hteFY9eXwuTQDJ7BJHiqpSShhi20H5huGEqmbhQBRcBV3K5lpUpnV28SlF4TJK1ZfFVi7cGr5XLq1Xgte9VffKUinmy8RzSIMSvMyfGtwe4Ar0KQeiVrYbdqRsITappjH0zVyU4sQczfxFJjq0OOPiAeF01FRTcLkD5URYXPHQpBUP1ooyEl4vSTboqRIDgoylmOdR~2XJDjF2noSn5Xu6jzm7-ec6jMxtTowpLpI6x5TCHIRmiDKgDXMnNF7MKGF~HkvfqA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="1155">Analyst Green 3D</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="873" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/873/thumb_centered/Logo_handrawn_Legal_light-blue.png?timestamp=1400143645&amp;Expires=1775476109&amp;Signature=cHm9ShEH8fL6EzdNvWwJhJ7~Qc-RzqP7jsw9FUpUqAwP7KeLQXXfnUgoXwhX331XEWbJtRXoq5dOjp1MSxbFGwi1gfpmikzUq9nlWIQlx-6ajeLLVo9~jawd99DZQzorBP2xZdSwyT6n-BhiVuJ7cDwsn7jM37BCgLAOcjggkSETm2ioykkiNtSZkcYJgfZI54rWUGsnoBeE3oRVMu2vfO8R20YxDMcFkPK7f0yFc0h9IWoIje0ZtYI~TjKC7deaB3KIbRxyw07-Sew0E4J0wsG~qwFkiylIpiMTfveejCmaL9yyN8PHgO6cjeRNTEKZ8bbhPCDw4Ju5mrKM42bBBQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="873">Legal Light Blue Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="907" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/907/thumb_centered/Logo_handrawn_Butcher_red.png?timestamp=1400143641&amp;Expires=1775476109&amp;Signature=hQR9JE8d1R5vCJxVN0O3wg21SXSnEI8AEC~Gyr9qw6rsWGdg~kjHB16BxrQDxxIE9BeGTZVBiIaNfB-5TBKxBDP1jBisGgULhZ-M~st7NP2bolE1V1ZFr6sVLMjtEIdShAzDsANe78qvS0tYkdSx6LCScYsq1Amapau6axMqdrf9HlFDQLEFGyUzieYY37DaH3Nt54XWk9afeTUd0ZHxeIC9zcJnNp1prjIMLBC9ZWPSUOJo42T7oon82iyCMZl8clzZnVKxhvTbltRrIgf~33fbAAnH7wcgKiGlov5nEKbCcJSXs-kGsPTQR~NcBPzfdFxFCGGRZ4XbiMePVnnZxQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="907">Butcher Red Hand-Drawn</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="144" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/000/144/thumb_centered/Logo_HandymanRepairs.png?timestamp=1400143637&amp;Expires=1775476109&amp;Signature=PVeQ9L3UWABkx5dJ99H1IEHkFIno3QCnR7Vq89r~4UqNvyXt45Gf3WTO1x9uFMg~P3fHdYhWhIWTtJh3h5n860GQCf9v17PVz0vtBrgevZL2mwyZ2KsLkeY~Cv9Szj0PcHBPFEZCIfP8ePJ7myL~hOaYt91sixPccgAYdf0pB9Ror6S6c2iu6axFHwyV~Qz4WwgHvFOXeMdsMZmFaBKq~TVR1-wWiBGanjHStMwwQo20P8EqA6kb0H-WIOmGVEL0m7dUlvvDGlOttKPmUtWfLFV8I~tFpoDrbNQ34x2dPLhE83RbVQJRmzgxZh66TPu8~SYtO-PkduMu9PmL7qP5Cg__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="144">Handyman Yellow</a>
				</div>
				
	
			
	</div>

</div>
	</div>

	<div class="tab-pane" id="people" role="tabpanel" aria-labelledby="people-tab">
		<div id="people_list">

	<br>
			
	<div class="row text-end">	
			
		<div class="col">
			Filter by Color
		
			<a class="text-decoration-none mx-1" title="All" data-remote="true" href="/logos?category=PEOPLE">
				<img class="" style="position: relative; top: -2px;" src="https://assets.invoicehome.com/all-colors-selected.png" width="18" height="18" />
</a>		

				<a class="text-decoration-none mx-1" title="Black &amp; White" data-remote="true" href="/logos?category=PEOPLE&amp;color_id=7">
					<i class="fa fa-circle fa-lg" style="color: black"></i>
</a>
		</div>
				
	</div>

	<div class="justify-content-center pagination m-3">
		<div role="navigation" aria-label="Pagination" class="pagination"><span class="previous_page disabled" aria-label="Previous page">&#8592; Previous</span> <a class="next_page" aria-label="Next page" rel="next" data-remote="true" href="/logos?category=PEOPLE&amp;id=194911634&amp;page=2&amp;ref=">Next →</a></div>
	</div>

	<div class="row">
	
		
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8004" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/004/thumb_centered/accountant.png?timestamp=1436617980&amp;Expires=1775476109&amp;Signature=q5R9uYAGIYqJlBheX-6yYJF7vdI10EU~BsTY2JNdgN33Dwn~m5TLTi7CScStR6kQVRsrE~dHBdOxsb1vYZjpBC4jOpqihTG6OUYdptC-wXPzCdHKmC1LpRreRK-82MBG4E~BjCAF3OJYBeygDjCQVIg6vlVfNzHluP~Y-vJ-AFYgNj9HuQtMofJhz3-VUo6-TQ6riwSg4diBLKflB-UX7ZIv3v-uuZA18e~XAJlmUOPhNlL7L8pO-FQFWlcK5kwq1wJaSOqQitOMy10xf-FKU91V5~VqXG2p4L1~bl1lUurBuMx4FEpfQbDG3kPCVompfmzfdu18m1kZ2DPXGKEGTw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8004">Accountant</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8059" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/059/thumb_centered/accountant_bw.png?timestamp=1443024228&amp;Expires=1775476109&amp;Signature=qeFrY97yGGQxNLGOc07e1BAJ3-sRje4xj99~04mHPlZZwVpHItpfBwG3SrtUR1qIW1vU4bMl6otsl~7mRlaAxUT6cVBVDL-PItw1HmfilSIGgqpTY3WYGgEWrjoKy23uKhK4ktWnoIQKL2UDIqF2xipe9nyX5gQmKfZ07PXKjIH~sH9SDIUnjHen-5rcPjETm2TN75cMefQkJUsrwlub9FceBIfc5td9RvCyrnBlubdQzPg7xltP4RlCSqhVFI1tL2hBjiFwXK-pTDn25EBZyeIsF7Dw1~dy-Ca-~~4ywjF8UU5DFgTixYJGUhPVuUUGOQZ-pyjQDZwoa3h6gF0lPQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8059">Accountant B&amp;W</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="113413" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/113/413/thumb_centered/accountant_woman.png?timestamp=1472480304&amp;Expires=1775476109&amp;Signature=YOzaF-t1mTFzdSDqjJdC08ef1UMVls15krNY6xYz8vWIYD0b4StisXTTAIb-KpnbQiyy~DoGkiBihZqWmfNXUG8ltoCevrs41Z9xBIGLbTW87nt6D7FFMe4gDlIQTFR~NH4Zw64pLmNPDMRXqYwPeb~X7ArutLhIbPphuI6qEJA-0lpritqt6GGpo3-Xtlujw~vgYhWZFM1-ETajdwI2JU8o5~gQL1frSt3cUh3ZOADnjWKgr91-tf8khiICposmncA0Czwd9b9Rnh~pTV7SmNeOtRMAeqWhyq4yqsOb1dE1hMYUwDa25uN6yVwrrUtD7b6hl34pTyX8QC8pp3qQ6g__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="113413"><span class="translation_missing" title="translation missing: en.jobs.accountant_woman">Accountant Woman</span></a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8005" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/005/thumb_centered/actor.png?timestamp=1436617426&amp;Expires=1775476109&amp;Signature=f416htBybMq5kx0HKAqDS77NXBArBbvdHnIS2N6b2Tclc~mY0GxDgxmcyEt~p6nIIVeTAb1rcmjSDq06KCz2naUtf4xznnN4hsrEphjG6JxE~MoNj-f8eQ6SEIW-H5Y9eSqSyqTqUPjY-C5yw0iOV6fiZ44B4YA5GcIVNNjOLci2AHOJDChFJvb3UgtjBhFUEz0nHN0rNMewzn0wmp0t7QSjBYshttNdyADH5n7ff-k1FpzV3CEzWf4iOBhyhq1M-slFOjAdjNXw4CM1x9rZ3EjQFLEw41J0a1RhvE86CseNiVMoTScbMFj7-3YGBfL5ebzoYs3lXGGaWS02spFLrA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8005">Actor</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8060" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/060/thumb_centered/actor_bw.png?timestamp=1443024232&amp;Expires=1775476109&amp;Signature=YDzFGZ8np5wkRSjJu~LonEpbzdEIzPCocriJxZUg6PrqlUfoCRL6jMfq3ZCK-~yUmDJnzc4mhsmiz3dnrV8IGVboUxrk~l6SAYTfm1gO0Fb1rzs6zkb2mCfPvH0xsu3InVJYUd4tcnlV33i5NTtu8eNm45X5bMOLrU17W5d2SJyKkBcx9rxPFQiadBV34YKyAmJwgHcHhH3h4BO3OWqueYDTG6iYsy9aDgvXoLkTGmiaHTFNDy0dS1GtKY-ugWbY80BLx2JXz5a1Qp5xsO--NCqZh0jmXfEyI5ToYuLwRqKHk5bWYRKtjF9wC6yu81JgFDkNFheEpySO-0CRwxQBBQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8060">Actor B&amp;W</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="113414" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/113/414/thumb_centered/actress.png?timestamp=1472480304&amp;Expires=1775476109&amp;Signature=QYYN8T3fgMWSLM8TL~jQbroCsxT-Pj0WEONhitawV07bsizEQD9D6L9-IMqIj8-JB75Y4~gFrCyWuWO~~bDHJRROYnjnA3Bd6Z~w1AI2NY28yoEX1mev8VRRWjZvVTLLF8nQbXLDE8Vwi7s6SzpR2T7j5mgVHshMfD~ku9KMHb~ShLDXaUOoHRYeTx6XqUTFx8SI4DfBeVO5TSkqzimS-xbrm3~Q-mftzVrLm4A9lyVyTftPCyf254U1uDudBrUxIoSfru9Yrelc5JuEKHuZoaJJEXRKt3Lc3lFsnG5u8521wsEEshPLw-w5TjAv61o0T51mhtogSrttbTHcB5OZBw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="113414"><span class="translation_missing" title="translation missing: en.jobs.actress">Actress</span></a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8006" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/006/thumb_centered/agent.png?timestamp=1436617426&amp;Expires=1775476109&amp;Signature=cn7e9XM2Axos3XAOMJMTqn1IGrTM3vQx8WTWMr-sIpMJbS76zZkNQheEyonB4wb~nxXUomMuc4ox3C-V~CAj~-awavHW18yRwJIAKkP4jKIvEqdfIV9yND5B2m2GRlPINNAu-tNOHONBMUP-vy6gLTRngiqTpXDdPZG3oQz44Y3ukTmylYCQXT5~tbMiHpORdET9dY6GnJ2lF8xXJ3FoIhdzWVaQGzQpgnycOEoEpdSjtE-D4xlTMdd09A3BiFUB8C~IiZH2TI6NXnPw8yhBDaGFagxvvR3JpGuNXL4FjHtnmCE6HteF86OUfbHsl07ubv-8hAuvVR9BmJaNb0yOSw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8006">Agent</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8061" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/061/thumb_centered/agent_bw.png?timestamp=1443024233&amp;Expires=1775476109&amp;Signature=KocPoLoJmYKoMp~k~-AvgyYqwSpdKBbQ2j8qHYZ906wCiQjzJFS1~Yvz4jLnLtecyfbOKPlEOEQHf3k8MRVXy3TWAtzO-eaes8lFDzmjwKxdHzmXGc4aY4E9SBcCRnEeBKC6MfppI-xlQReHE1yuQdAR-TDkS~mR6jblicO4kjzVFrwyqUcotEzOsV6WSSm2GO5h4JTz667tnEsQF2V-ujyLdtquCBWQODkZnrp6aaVxqUxZ-9VNQghWbNp-IrKabLbnZMzNbb3Tyu7BvmfOa2rYM5YzKEdoIS3ILXhpXkDSyywLK33-sACCEIjN1OMuaD7TkD16-~17q4AhmPqmrA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8061">Agent B&amp;W</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="8007" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/008/007/thumb_centered/analyst.png?timestamp=1436617427&amp;Expires=1775476109&amp;Signature=lxEXzBSwn1I2BYiYFbpsMbJ-QbNVj2ucYwnLBi5DYksqu2X4~XhvnwKMUN9fq9T1QJZKWlWznHWtugkm8cgCcha4zfFrxmSF2XGluQMRuvjZ5c9bAoCxcwWhEZMLSPy6cxmuKCFiqzG~K6Ytu0A8MsvlUZOV7ydM~d4MGLYPWYaPd3MWeQrc2KBq86EirVSlBkdcf87KPCA8Wwi363GyXZgfF5g1gi~NmgCJSlTiyq8WMqXtQ7X-7IRanxgp5vrW8B9aP7ACTzRgJ7Oy~tH~H1-sXcsSN8JidZg1Ge0jUvfrojYPBcuLjELFbc6l1ZOKqhGG9hunrYDD0ocB3ExrWw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" /><br>
					<a href="#" class="choose-logo underline bold darkblue" data-index="8007">Analyst</a>
				</div>
				
	
			
	</div>
	
</div>
	</div>

	<div class="tab-pane" id="jobs" role="tabpanel" aria-labelledby="jobs-tab">
		<div id="jobs_list">
			
	<br>

	<div class="row text-end">	
			
		<div class="col">
			Filter by Color

			<a class="text-decoration-none mx-1" title="All" data-remote="true" href="/logos?category=JOBS">
				<img class="" style="position: relative; top: -2px;" src="https://assets.invoicehome.com/all-colors-selected.png" width="18" height="18" />
</a>

				<a class="text-decoration-none mx-1" title="Black &amp; White" data-remote="true" href="/logos?category=JOBS&amp;color_id=7">
					<i class="fa fa-circle fa-lg" style="color: black"></i>
</a>

				<a class="text-decoration-none mx-1" title="Red" data-remote="true" href="/logos?category=JOBS&amp;color_id=1">
					<i class="fa fa-circle fa-lg" style="color: rgb(204,61,59)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Beige" data-remote="true" href="/logos?category=JOBS&amp;color_id=8">
					<i class="fa fa-circle fa-lg" style="color: rgb(226,144,0)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Yellow" data-remote="true" href="/logos?category=JOBS&amp;color_id=5">
					<i class="fa fa-circle fa-lg" style="color: rgb(253, 205,0)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Orange" data-remote="true" href="/logos?category=JOBS&amp;color_id=6">
					<i class="fa fa-circle fa-lg" style="color: rgb(255,128,53)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Blue" data-remote="true" href="/logos?category=JOBS&amp;color_id=2">
					<i class="fa fa-circle fa-lg" style="color: rgb(54,116,197)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Light Blue" data-remote="true" href="/logos?category=JOBS&amp;color_id=3">
					<i class="fa fa-circle fa-lg" style="color: rgb(79,178,218)"></i>
</a>

				<a class="text-decoration-none mx-1" title="Green" data-remote="true" href="/logos?category=JOBS&amp;color_id=4">
					<i class="fa fa-circle fa-lg" style="color: rgb(80,175,58)"></i>
</a>
		</div>
				
	</div>

	<div class="justify-content-center pagination m-3">
		<div role="navigation" aria-label="Pagination" class="pagination"><span class="previous_page disabled" aria-label="Previous page">&#8592; Previous</span> <a class="next_page" aria-label="Next page" rel="next" data-remote="true" href="/logos?category=JOBS&amp;id=194911634&amp;page=2&amp;ref=">Next →</a></div>
	</div>

	<div class="row">

		
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25275" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/275/thumb_centered/accountant.png?timestamp=1450354638&amp;Expires=1775476109&amp;Signature=FLmhlgONKK4r2iWNjLayhrrYF4a6CRISJi54NfXIUYRjnrN0Eet9rYVtVQrDs-aKNLIy0RGO9RwFTfQAfSEM8nChBvMQdHJo-87NZEzPoQ~JZSshCE~rRHZdkxD0Q-SEwCWRpikCEeCHDgiHOoe2QsuRPq~XK7tK~2XcD0aWEN92PetTjFKrdkQszBMXu2aU~7-SY5VwdcO2gigvYNHiUeazlZOsxoFoWtH9j8n0BI4XoNzGzdxfHOMhfqbYA0Z~vjHBiMoxUHMlHzILZhZXHJNYPup2fWgKb7RXSOxBgjkG3uQqhe8wf9taKPJ7u3QxnPHHnUsEdBeo~3jmAtmDmQ__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25275">Accountant</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25274" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/274/thumb_centered/actor.png?timestamp=1450354656&amp;Expires=1775476109&amp;Signature=GtKlWpH0L7MBeHlKxArvkhpUDKHQFLZlhgoWjxl30qcuJLnvCdV3fGkLlPECmTES4UygmhvTQyWtbSkBK1N4KedHTPLCMDb9qPCS6CavIhN8DNgKjTXjDR8CEmeDQlsGYZgL0g1N9IQXXu860UoggPYxCBf0IBnZKycYk0ZzwE~wO3NBiWZIKQFRuov4xy0o5fQbOyLcwlA4FSAkq2QsfRa5lKT8bQ-ZVA8TscoxBmS0VIacerCR86P4w8PgWXMo9OEXxSu2ijnj5F7MgFiBaf4HcmXQHR9ls5wWXXCOCLhn7Tz74CPVBW7mgGW08dVod06wkRStL3NPHsAqu6v~bA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25274">Actor</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25273" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/273/thumb_centered/agent.png?timestamp=1450354678&amp;Expires=1775476109&amp;Signature=eJOPgqirmRdSMASIYwivfPJZEqZDaxIAHFuRSFQLE8S8LYrxLZRH0MEo0-O2rM8TeAYwwflSL8imdXAkxY-J0VwB1bmwUDxRT-pghvJg3hlb~lgz5YKWZO3vhkhNqMkjw5ELeoKArlzfhyUkrwzD~M4qyxoZfVSlcdWhgcp0vCJzHQmjbv9BM6-uqFsbmUuzKqDIRcRU7~xIO2KRquNmkbBLJnlixDseYzg1hycxdOpnbr-zGwO0kI76FEEiKJ3ARqQ5A6tpMyRQNhbIUv69gOt0JMxwA8flkDTW8hB1ggGU3F1enIS-3JzY5IIRnIgI9jC8oBIQUZtH~sex8OaJ6w__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25273">Agent</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25272" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/272/thumb_centered/analyst.png?timestamp=1450354697&amp;Expires=1775476109&amp;Signature=V8fVv-NKlr4bIW9F7QXGYiMxtvwlsqaEj3wcUQrFmzSXw3U0npyE8mQN4XoDirRUJ5rZx0xztx8EjdeO9IjI08sFqMr5fmQvCeB~7R9dCIvbXt0wDhatQhObzMD7uNEaVJAgyCk~bKb-z17Q96nlu7RueafpC3E2rlhx5eqgriF1cmwMOXsXc6RiRQqH3GX56bJoK-a1GrT2T8DclMm71VZBBKU2LK3cGbVr9jC1sio0lf5uf0IIHMEfFw8csSAkgJUyiDx9wZ30XWINXJS31IX2bRbmPf-Zpr54vDr6nECRwBga6jeGoEZyG1SxymiL7ulHnVyzmYbaQ-mRmwzy1Q__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25272">Analyst</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25271" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/271/thumb_centered/architect.png?timestamp=1450354716&amp;Expires=1775476109&amp;Signature=YcXdzLxtWxA8oRwbdNf0mrwVIqQWdqK29fmYs4V2Ulh-AD9ViVqq8ukjaKCunLWzCWTcjgxUiGTEx7lxblyqv0-DvGAkrPyygtqgKjsuU7ZXw1G-053DLMezMrXHk5U3~tQVPy9AwiXTQShk9oBZWaZIb0h68wRe6ZaIPf37PG8YIbVEIE4ksvnrM6IGSauK~8sXEHn2~RBixldWb8Cs78ovLAhPTKbOyH1I6Zjn0BcibarCIEUDqgO7uy6l9PqsTlQeRUvikN5pBUttt0Z4bEM06cOF2Ed0FFNDIHOR4Qq2Rtthux3GJd3xwdS93sRcExFWMeMK5qCvIoRHwKWvww__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25271">Architect</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25270" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/270/thumb_centered/babysitting.png?timestamp=1450354733&amp;Expires=1775476109&amp;Signature=UGjUrJ-B0c2xzomJ89b8kWb8sS~q4nBZqjxsb0PkInVatr-pRrUW1N6MhYE9DQL7PEzWN~IObXC~TloWwCh-o7gi1aPdTQa~KnQhAkMDBe5CPeynCunVD8HE4qpIVymuBP5kYkYFnSPxN11n5-baLXHOIrUY2p4uj4D0a-AQ6901D6vOGxqmz4EReDi7-dBMNH1fKQaSj55N9pZWt5F9peptxgleFuR2ZfTi68tOidTEssg76exYW-OFd7fMJ8OUxKi2lyTitsZ9lgD1ktQc7CXjyWvy25MWIDipP5WRAOypp35paeKzpeu8XnrKhNHXULdohKWI1td5DI9-77w1MA__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25270">Babysitting</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25269" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/269/thumb_centered/babysitting-2.png?timestamp=1450354751&amp;Expires=1775476109&amp;Signature=VlsimHqPAkLkx4M8EXX9n4eo8yUkM1HvHHuExBctgKJcUQTwN3YEcmKSd2XDghejSeNaSAPyORbLWgYo8nMcqzB37s79auzUKEUrfNO3MT0jpQHyTAjKj9fKfeeN6J~hWT2lcYEAs1whu7Sz6jSg-rnQ-hPjrxZfWjwZCgqhqYN17WBDL9Ge8MYLI2l39VM5yyaU69AtGFEco1AR-2ZoEdNN3lKZQCVfu6pU96wHoE5irXectpnWxKg6RWzeHdYJcTI4k~0i-dQEM-0Dv4jrDtQOwsfHFuRsJRkF1Ep1P7-vfN7gSden8TpstiCNA0nBdcNtkKxVOipPX8e~EZzQ8w__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25269">Babysitting</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25268" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/268/thumb_centered/baker.png?timestamp=1450354765&amp;Expires=1775476109&amp;Signature=f~-JYWyU15bYJMcMfPwoeRxGNyhNU3lzyucOY0RiqjbkRG3ToY1wIAmM1awcqz-~~r7VH6oFRqL~5CDTXA2kjtVMopxK~3mFP9SOLUSwZhP5zNK0HpDqrZNiOLGNu9ND-7dsbugeVOfSB7S8kKdbiHrtpjdPVdCDCJJy5jqrwsjfDIIs54G6rfuXCcf4EQQkJi8yz7T4XW~YwlaNF0pUTyNCznfa1ls8ammiUzEuKhNIgJKTrd2dW-pMTKIKoEE3tyP0zrEmSprSRnemxEWtbnsQrTglwikF45s3EgavAxMqdWHtIkXl9Xrzq6xFfDPGu5t0q~i-jBQ2jz5gv4dmbw__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25268">Baker</a>
				</div>
				
							
				<div class="col text-center my-3 p-0">
					<img title="Select Logo" class="choose-logo acts-as-link" data-index="25209" src="https://d23o3umie6vb7x.cloudfront.net/logos/files/000/025/209/thumb_centered/baker-2.png?timestamp=1450355655&amp;Expires=1775476109&amp;Signature=l3yc19J7N0fwv4kHc5aRdmeZIqAm3eKycwOqyds-kVK4DNF2QiSGqxPXk5cekIJB4wly6xi2k8mVCOo5gEhOftkKluoBOitSV6FSZyEJDI7U7KffYj~7a2O-NYnst-EmUlQbwQonKqGY1OOwtagAWAWsEZyFUzyzRgorwqBt9re5bMMLl-Z3vXzw7~pM~SCPukpc-V4HV~ro9P4SSIOMYeAHs5hGYuykVpit5WB2iB5-JKm4SHQq16Yrpw5WPccpjXwJG09xQzuUMCIwHYasANm8d~W38Za2ALuvQ8vOchc7DdepO7lUFGrOYU7-7a8Q1bCEWWcos589dOvM-K9lRg__&amp;Key-Pair-Id=APKAJ5JUFZUTW73QIUFQ" width="200" height="100" /><br/>
					<a href="#" class="choose-logo underline bold darkblue" data-index="25209">Baker</a>
				</div>
				

			
	</div>

</div>
	</div>

	<div class="tab-pane " id="your_logo" role="tabpanel" aria-labelledby="your-logo-tab">
		<div id="your_logo_list">

	<br>



	
<div id='new_logo_form'>

  <div class="row text-center my-3" id="spinner" style="display: none;">
    <div class="col">
      <i class="fa fa-spinner fa-spin fa-2x blue"></i>
    </div>
  </div>

  
  <div id="logo-div row">

    <div class="col">

      <form class="new_logo" id="new_logo" enctype="multipart/form-data" action="/logos" accept-charset="UTF-8" data-remote="true" method="post">
        
        <input type="hidden" name="invoice_id" id="invoice_id" value="194911634" />


        <label for="logo_file" class="form-label">Select Your Logo File</label>
        <input class="form-control form-control-sm" type="file" name="logo[file]" id="logo_file" />
        <div class="form-text">Your logo must be a GIF, JPG or PNG image, and a maximum of 5 MB in size.</div>

</form>

    </div>

  </div>

</div>


</div>

	</div>

</div>

			</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<input type="hidden" name="choose-last-logo" id="choose-last-logo" value="" />

<div class="modal" tabindex="-1" id="signatureModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			
			<div class="modal-header">
				<h6 class="modal-title">Select Signature</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			
			<div class="modal-body">
				<ul class="nav nav-tabs" role="tablist">

  <li class="nav-item" role="presentation">
    <a class="nav-link active" href="#your_signatures" aria-controls="your_signatures" role="tab" aria-selected="true"><i class="fas fa-fw fa-signature blue me-1"></i>Your Signature</a>
  </li>

</ul>

<div class="tab-content">

	<div role="tabpanel" class="tab-pane active" id="your_signatures">
		<div id="your_signatures_list">

	<br>



	
<div id='new_signature_form'>

  <div class="row text-center my-3" id="signatureSpinner" style="display: none;">
    <div class="col">
      <i class="fa fa-spinner fa-spin fa-2x blue"></i>
    </div>
  </div>


  <div id="signature-div row">

    <div class="col">

      <form class="new_signature" id="new_signature" enctype="multipart/form-data" action="/signatures" accept-charset="UTF-8" data-remote="true" method="post">
        
        <input type="hidden" name="invoice_id" value="194911634" />


        <label for="signature_file" class="form-label">Select Your Signature File</label>
        <input class="form-control form-control-sm" accept="image/png,image/gif,image/jpeg" type="file" name="signature[file]" id="signature_file" />
        <div class="form-text">Your signature must be a GIF, JPG or PNG image, and a maximum of 5 MB in size.</div>
        <div class="form-text">For best results, upload a bold signature on a solid white background.</div>

</form>

    </div>

  </div>

</div>


</div>

	</div>

</div>

			</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<input type="hidden" name="choose-last-signature" id="choose-last-signature" value="" />



<div class="modal" tabindex="-1" id="currencies-modal">
	<div class="modal-dialog">
		<div class="modal-content">
			
			<div class="modal-header">
				<h6 class="modal-title">Change Currency &amp; Formatting</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			
			<div class="modal-body">
				<div id="currencies-index">

	<div class="row m-1">

		<div class="col form-group">
			<label for="currency" class="form-label">Currency</label>
			<select name="currency" id="currency" class="form-select form-select-sm"><option value="AED">AED</option>
<option value="AFN">AFN</option>
<option value="ALL">ALL</option>
<option value="AMD">AMD</option>
<option value="ANG">ANG</option>
<option value="AOA">AOA</option>
<option value="ARS">ARS</option>
<option value="AUD">AUD</option>
<option value="AWG">AWG</option>
<option value="AZN">AZN</option>
<option value="BAM">BAM</option>
<option value="BBD">BBD</option>
<option selected="selected" value="BDT">BDT</option>
<option value="BGN">BGN</option>
<option value="BHD">BHD</option>
<option value="BIF">BIF</option>
<option value="BMD">BMD</option>
<option value="BND">BND</option>
<option value="BOB">BOB</option>
<option value="BRL">BRL</option>
<option value="BSD">BSD</option>
<option value="BTN">BTN</option>
<option value="BWP">BWP</option>
<option value="BYR">BYR</option>
<option value="BZD">BZD</option>
<option value="CAD">CAD</option>
<option value="CDF">CDF</option>
<option value="CHF">CHF</option>
<option value="CLP">CLP</option>
<option value="CNH">CNH</option>
<option value="CNY">CNY</option>
<option value="COP">COP</option>
<option value="CRC">CRC</option>
<option value="CUP">CUP</option>
<option value="CVE">CVE</option>
<option value="CZK">CZK</option>
<option value="DJF">DJF</option>
<option value="DKK">DKK</option>
<option value="DOP">DOP</option>
<option value="DZD">DZD</option>
<option value="EGP">EGP</option>
<option value="ERN">ERN</option>
<option value="ETB">ETB</option>
<option value="EUR">EUR</option>
<option value="FJD">FJD</option>
<option value="FKP">FKP</option>
<option value="GBP">GBP</option>
<option value="GEL">GEL</option>
<option value="GGP">GGP</option>
<option value="GHS">GHS</option>
<option value="GIP">GIP</option>
<option value="GMD">GMD</option>
<option value="GNF">GNF</option>
<option value="GTQ">GTQ</option>
<option value="GYD">GYD</option>
<option value="HKD">HKD</option>
<option value="HNL">HNL</option>
<option value="HRK">HRK</option>
<option value="HTG">HTG</option>
<option value="HUF">HUF</option>
<option value="IDR">IDR</option>
<option value="ILS">ILS</option>
<option value="IMP">IMP</option>
<option value="INR">INR</option>
<option value="IQD">IQD</option>
<option value="IRR">IRR</option>
<option value="ISK">ISK</option>
<option value="JEP">JEP</option>
<option value="JMD">JMD</option>
<option value="JOD">JOD</option>
<option value="JPY">JPY</option>
<option value="KES">KES</option>
<option value="KGS">KGS</option>
<option value="KHR">KHR</option>
<option value="KMF">KMF</option>
<option value="KPW">KPW</option>
<option value="KRW">KRW</option>
<option value="KWD">KWD</option>
<option value="KYD">KYD</option>
<option value="KZT">KZT</option>
<option value="LAK">LAK</option>
<option value="LBP">LBP</option>
<option value="LKR">LKR</option>
<option value="LRD">LRD</option>
<option value="LSL">LSL</option>
<option value="LTL">LTL</option>
<option value="LVL">LVL</option>
<option value="LYD">LYD</option>
<option value="MAD">MAD</option>
<option value="MDL">MDL</option>
<option value="MGA">MGA</option>
<option value="MKD">MKD</option>
<option value="MMK">MMK</option>
<option value="MNK">MNK</option>
<option value="MNT">MNT</option>
<option value="MOP">MOP</option>
<option value="MRO">MRO</option>
<option value="MUR">MUR</option>
<option value="MVR">MVR</option>
<option value="MWK">MWK</option>
<option value="MXN">MXN</option>
<option value="MYR">MYR</option>
<option value="MZN">MZN</option>
<option value="NAD">NAD</option>
<option value="NGN">NGN</option>
<option value="NIO">NIO</option>
<option value="NOK">NOK</option>
<option value="NPR">NPR</option>
<option value="NZD">NZD</option>
<option value="OMR">OMR</option>
<option value="PAB">PAB</option>
<option value="PEN">PEN</option>
<option value="PGK">PGK</option>
<option value="PHP">PHP</option>
<option value="PKR">PKR</option>
<option value="PLN">PLN</option>
<option value="PRB">PRB</option>
<option value="PYG">PYG</option>
<option value="QAR">QAR</option>
<option value="RMB">RMB</option>
<option value="RON">RON</option>
<option value="RSD">RSD</option>
<option value="RUB">RUB</option>
<option value="RWF">RWF</option>
<option value="SAR">SAR</option>
<option value="SBD">SBD</option>
<option value="SCR">SCR</option>
<option value="SDG">SDG</option>
<option value="SEK">SEK</option>
<option value="SGD">SGD</option>
<option value="SHP">SHP</option>
<option value="SLL">SLL</option>
<option value="SOS">SOS</option>
<option value="SRD">SRD</option>
<option value="SSP">SSP</option>
<option value="STD">STD</option>
<option value="STN">STN</option>
<option value="SVC">SVC</option>
<option value="SYP">SYP</option>
<option value="SZL">SZL</option>
<option value="THB">THB</option>
<option value="TJS">TJS</option>
<option value="TMT">TMT</option>
<option value="TND">TND</option>
<option value="TOP">TOP</option>
<option value="TRY">TRY</option>
<option value="TTD">TTD</option>
<option value="TVD">TVD</option>
<option value="TWD">TWD</option>
<option value="TZS">TZS</option>
<option value="UAH">UAH</option>
<option value="UGX">UGX</option>
<option value="USD">USD</option>
<option value="UYU">UYU</option>
<option value="UZS">UZS</option>
<option value="VED">VED</option>
<option value="VEF">VEF</option>
<option value="VES">VES</option>
<option value="VND">VND</option>
<option value="VUV">VUV</option>
<option value="WST">WST</option>
<option value="XAF">XAF</option>
<option value="XCD">XCD</option>
<option value="XCG">XCG</option>
<option value="XOF">XOF</option>
<option value="XPF">XPF</option>
<option value="YER">YER</option>
<option value="ZAR">ZAR</option>
<option value="ZIG">ZIG</option>
<option value="ZMK">ZMK</option>
<option value="ZMW">ZMW</option>
<option value="ZWD">ZWD</option>
<option value="ZWL">ZWL</option></select>
		</div>
		
		<div class="col form-group text-end">
			<label for="currency" class="form-label">Currency Formatting</label>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%s %n">
						<strong>৳ 0.00</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%n %s">
						<strong>0.00 ৳</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%s%n">
						<strong>৳0.00</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%s%n %c">
						<strong>৳0.00 BDT</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%n %c">
						<strong>0.00 BDT</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%c %n">
						<strong>BDT 0.00</strong>
					</span>
				</div>
				<div class="my-2">
					<span class="choose-currency-format text-decoration-underline fs-6 link-primary" data-id="%s %n %c">
						<strong>৳ 0.00 BDT</strong>
					</span>
				</div>
		</div>
		
	</div>
	
</div>

			</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>



<div class="modal" tabindex="-1" id="footer-label-modal">
	<div class="modal-dialog">
		<div class="modal-content">
			
			<div class="modal-header">
				<h6 class="modal-title">Edit Footer Label</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			
			<div class="modal-body">
				
				<form class="row m-2" id="footer-label-form" action="/invoices/194911634/update_footer_label" accept-charset="UTF-8" data-remote="true" method="post"><input type="hidden" name="_method" value="patch" /><input type="hidden" name="authenticity_token" value="-OKGp9GftTWNLsu1BT863_fJCwS1sF6cK3tNv5luhs0a6A_5MYvuSoo_bUyYtTYzv7aWMUFUm_XW1Syi22gN1A" />

					<div class="col-8">
						<div class="form-group">
							<input class="form-control" placeholder="New Footer Label" maxlength="80" size="80" type="text" name="invoice[footer_label]" id="invoice_footer_label" />
						</div>
					</div>

					<div class="col">
						<button type="submit" class="btn btn-primary">Update Label</button>
					</div>

					<div class="col-12 mt-4">
						<button type="submit" class="btn btn-link p-0 btn-sm" name="reset_footer_label">Reset to default &quot;Terms &amp; Conditions&quot;</button>
					</div>
					
					<div class="col-12 mt-2">
						<button type="submit" class="btn btn-link p-0 btn-sm" name="hide_footer_label">Hide label (label won&#39;t be displayed)</button>
					</div>

</form>

	
			</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>




        
    </div>

    <br>

    <div class="row">

    
    <div class="col">
      <a id="done-with-signup" class="btn btn-primary done w-100" rel="nofollow">
        <i class="fa fa-fw fa-save"></i>
        Save Invoice, Print or Send via Email
        
        

        
        
        

        
        
        
        
        
        
        
      </a>
    </div>
    

</div>


    
<style>
div.hr {
   width: 100%;
   text-align: center;
   border-bottom: 1px solid lightgrey;
   line-height: 0.1em;
}

div.hr span {
    background: #fff;
    padding: 0 20px;
}
</style>

<div class="modal guest-modal fade text-center" id="signup-modal" tabindex="-1" role="dialog" aria-labelledby="signup-modal-label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header text-center justify-content-center pt-4" style="background-color: #FFFAE3; align-items: center; flex-direction: column; border-bottom: 5px solid #FFCB08;">

        <img alt="Invoice Home" src="https://assets.invoicehome.com/assets/invoicehome-logo-4ee1266465652e01a9b0efda885a2f0abd8603008e02b6bcc502785427f1816d.png" width="165" height="30" />

        <h2 class="fs-6 text-secondary mt-3 lh-base">
          Enter your email to print, download, or send your invoice.
          
        </h2>

      </div>

      <div class="modal-body container">


        <form class="mt-0 mb-3 mx-auto col-md-6 justify-content-center" id="new_user" action="/users" accept-charset="UTF-8" data-remote="true" method="post">

          <div class="form-group mt-2">
            <input class="form-control mb-4" placeholder="Your Email" required="required" type="email" name="user[email]" id="user_email" />
          </div>

          <div class="text-center">
          
      <script type="text/javascript">
        function onSubmit(token) {
          var form = document.getElementById("new_user");
          var submitButton = document.getElementById("hcaptcha-submit-button");

          // Prevent double submission
          if (submitButton.disabled) return false;

          if (form.checkValidity()) {
            $(form).trigger('submit.rails');
          } else {
            form.reportValidity();
          }
        }
      </script>

      <button class="h-captcha btn btn-primary w-100 save" data-sitekey="b7c2ba22-5194-451e-b38a-fc9409acaba6" id="hcaptcha-submit-button" data-callback="onSubmit" data-disable-with="Continue to your invoice">
      Continue to your invoice
      </button>
		
          </div>

</form>
        <div class="mx-5 pt-3 pb-2">
          <div class="hr">
            <span>or</span>
          </div>
        </div>

        <div class="p-3">
          

<div class="row justify-content-center">

  <div class="col-md-6 col-sm-12 my-2">
    <a rel="nofollow" style="text-decoration: none;" data-method="post" href="/auth/google">
      <button type="button" class="btn btn-outline-blue w-100 d-flex justify-content-center align-items-center" style="font-size: inherit;">
        <img width="20" src="https://assets.invoicehome.com/assets/signup/google-0b1a883c85d94eaf0bcea1a409b520707e553d04c5e4e49d17e780546e9c274a.png" />&nbsp;&nbsp;Continue with Google
      </button>
</a>  </div>

  <div class="col-md-6 col-sm-12 my-2">
    <a rel="nofollow" style="text-decoration: none;" data-method="post" href="/auth/facebook">
     <button type="button" class="btn btn-outline-blue w-100 d-flex justify-content-center align-items-center" style="font-size: inherit;">
        <img width="20" src="https://assets.invoicehome.com/assets/signup/facebook-56d135bfe9046cc0c287a1a52d69d9e9d8f7ad352e73fcad4a877e36b4085302.png" />&nbsp;&nbsp;Continue with Facebook
      </button>
</a>  </div>

  <div class="col-md-6 col-sm-12 my-2">
    <a rel="nofollow" style="text-decoration: none;" data-method="post" href="/auth/yahoo_auth">
      <button type="button" class="btn btn-outline-blue w-100 d-flex justify-content-center align-items-center" style="font-size: inherit;">
        <img width="20" src="https://assets.invoicehome.com/assets/signup/yahoo-19c687b1b4d9865d962998b6021f6c485451b54f9b80ba703e9f88841581cdbc.png" />&nbsp;&nbsp;Continue with Yahoo
      </button>
</a>  </div>

  <div class="col-md-6 col-sm-12 my-2">
    <a rel="nofollow" style="text-decoration: none;" data-method="post" href="/auth/windowslive">
      <button type="button" class="btn btn-outline-blue w-100 d-flex justify-content-center align-items-center" style="font-size: inherit;">
        <img width="20" src="https://assets.invoicehome.com/assets/signup/microsoft-15274d6b587ba832b80c472c0cf7176975356a043696e1db481549039a818cfc.png" />&nbsp;&nbsp;Continue with Microsoft
      </button>
</a>  </div>

</div>

        </div>

        <span>By continuing, you are creating a new account with us.<br/>See our <a href='/terms?locale=en' class='text-decoration-underline' target='_blank'>Terms</a> for details.</span>

        <div class="mt-4 mb-2">
          <span class="fw-500 me-2">Already a user?</span><a class="btn btn-sm btn-outline-primary" href="/signin">Log In</a>
        </div>

      </div><!-- /.modal-body -->

    </div><!-- /.modal-content -->

  </div><!-- /.modal-dialog -->

</div><!-- /.modal -->






          </div>

          <div class="text-center my-5">
              <h1 class="fs-3">Select a Template</h1>
              <h2 class="text-secondary fs-5"><a id="done-with-more-invoice-templates">More templates inside!</a></h2>
          </div>

          <div class="row mb-3" id="new-invoice-templates">



  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=165">



      <img alt="Invoice Template En Neat " class="shadow img-fluid p-0" title="Invoice Template En Neat " src="https://templates.invoicehome.com/invoice-template-en-neat-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=1">



      <img alt="Invoice Template En Classic White " class="shadow img-fluid p-0" title="Invoice Template En Classic White " src="https://templates.invoicehome.com/invoice-template-en-classic-white-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=88">

        <span style="position: absolute; top: 50%; left: 50%; width: 40px; height: 40px; margin-left: -20px; margin-top: -20px"><i class="fa fa-circle fa-3x" style="color: white;"></i></span>
        <span style="position: absolute; top: 50%; left: 50%; width: 40px; height: 40px; margin-left: -20px; margin-top: -20px"><i class="blue-2 fa fa-check-circle fa-3x"></i></span>


      <img alt="Invoice Template En Band Blue " class="shadow img-fluid p-0" title="Invoice Template En Band Blue " src="https://templates.invoicehome.com/invoice-template-en-band-blue-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=164">



      <img alt="Invoice Template En Military Orange " class="shadow img-fluid p-0" title="Invoice Template En Military Orange " src="https://templates.invoicehome.com/invoice-template-en-military-orange-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=73">



      <img alt="Invoice Template En Us Flag " class="shadow img-fluid p-0" title="Invoice Template En Us Flag " src="https://templates.invoicehome.com/invoice-template-en-us-flag-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=3">



      <img alt="Invoice Template En Modern Red " class="shadow img-fluid p-0" title="Invoice Template En Modern Red " src="https://templates.invoicehome.com/invoice-template-en-modern-red-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=206">



      <img alt="Invoice Template En Cool Waves " class="shadow img-fluid p-0" title="Invoice Template En Cool Waves " src="https://templates.invoicehome.com/invoice-template-en-cool-waves-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=297">



      <img alt="Invoice Template En Dexter " class="shadow img-fluid p-0" title="Invoice Template En Dexter " src="https://templates.invoicehome.com/invoice-template-en-dexter-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=87">



      <img alt="Invoice Template En Mono Black " class="shadow img-fluid p-0" title="Invoice Template En Mono Black " src="https://templates.invoicehome.com/invoice-template-en-mono-black-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=39">



      <img alt="Invoice Template En Oldie " class="shadow img-fluid p-0" title="Invoice Template En Oldie " src="https://templates.invoicehome.com/invoice-template-en-oldie-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=4">



      <img alt="Invoice Template En Classic Blue " class="shadow img-fluid p-0" title="Invoice Template En Classic Blue " src="https://templates.invoicehome.com/invoice-template-en-classic-blue-750px.png" width="360" height="510" />

</a>
  </div>


  <div class="col-2 p-2 position-relative">


    <a rel="nofollow" data-remote="true" href="/invoices/194911634/change_template_on_new?invoice_template_id=215">



      <img alt="Invoice Template En Connect Rbw " class="shadow img-fluid p-0" title="Invoice Template En Connect Rbw " src="https://templates.invoicehome.com/invoice-template-en-connect-rbw-750px.png" width="360" height="510" />

</a>
  </div>


</div>

          <style>
  .list-inline-item:not(:last-child) {
    margin-right: 0;
  }

  .list-inline-item:not(:last-child):after {
    content: "·";
    margin-right: 0.1rem;
    color: #6e6e6e;
    vertical-align: middle;
  }
</style>

<footer class="my-5">
  <div class="row text-center">
    <div class="col">
      <ul class="list-inline">
        <li class="list-inline-item">
          <a href="/" title="Home" class="btn-link text-muted lh-lg">Home</a>
        </li>

          <li class="list-inline-item">
            <a href="/templates/invoice" title="Invoice Templates" class="btn-link text-muted lh-lg">Invoice Templates</a>
          </li>

        <li class="list-inline-item">
          <a href="/features" title="Features" class="btn-link text-muted lh-lg">Features</a>
        </li>

          <li class="list-inline-item">
            <a href="/signin" title="Sign In" class="btn-link text-muted lh-lg">Sign In</a>
          </li>
          <li class="list-inline-item">
            <a href="/signup" title="Sign Up" class="btn-link text-muted lh-lg">Sign Up</a>
          </li>

        <li class="list-inline-item">
          <a href="/terms" title="Terms" rel='nofollow' class="btn-link text-muted lh-lg">Terms</a>
        </li>

        <li class="list-inline-item">
          <a href="/sitemap" title="Sitemap" class="btn-link text-muted lh-lg">Sitemap</a>
        </li>

        <li class="list-inline-item">
          <a href="/privacy" title="Privacy" rel='nofollow' class="btn-link text-muted lh-lg">Privacy</a>
        </li>


        <li class="list-inline-item">
          <a href="/faq" title="FAQ" class="btn-link text-muted lh-lg">FAQ</a>
        </li>

        <li class="list-inline-item">
          <a href="/contact" title="Contact Us" class="btn-link text-muted lh-lg">Contact Us</a>
        </li>

        <li class="list-inline-item">
          <a href="https://www.facebook.com/invoicehome" title="Facebook" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">Facebook</a>
        </li>

        <li class="list-inline-item">
          <a href="https://twitter.com/InvoiceHome" title="Twitter" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">Twitter</a>
        </li>

        <li class="list-inline-item">
          <a href="https://www.youtube.com/channel/UCe2AUob8Lw3yvKFC7TjFBzg" title="YouTube" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">YouTube</a>
        </li>

        <li class="list-inline-item">
          <a href="https://www.pinterest.com/invoicehome" title="Pinterest" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">Pinterest</a>
        </li>

        <li class="list-inline-item">
          <a href="https://www.instagram.com/invoice_home" title="Instagram" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">Instagram</a>
        </li>

        <li class="list-inline-item">
          <a href="https://www.linkedin.com/company/invoice-home" title="LinkedIn" target="_blank" rel="noreferrer" class="btn-link text-muted lh-lg">LinkedIn</a>
        </li>

        <li class="list-inline-item">
          <a href="/blog" title="Blog" class="btn-link text-muted lh-lg">Blog</a>
        </li>

        <li class="list-inline-item">
          <a href="/about-us" title="About Us" class="btn-link text-muted lh-lg">About Us</a>
        </li>

        <li class="list-inline-item">
          <a href="/press" title="Press" class="btn-link text-muted lh-lg">Press</a>
        </li>

      </ul>
    </div>
  </div>

  <div class="row text-center">
    <div class="col">
      
<div class="row text-center" style="padding: 1em 0;">
  <div class="col-md-12">
    <a href='https://play.google.com/store/apps/details?id=com.invoicehome.invoicehome&utm_source=homepage&utm_campaign=googleplay&pcampaignid=MKT-Other-global-all-co-prtnr-py-PartBadge-Mar2515-1'><img alt="Get it on Google Play" title="Get it on Google Play" src="https://assets.invoicehome.com/assets/googleplay.en-9f56a859a380a285f28919e1f9518dbd392ef6180136d742628062935bd39e01.png" width="162" height="63" /></a>
    <a href="https://itunes.apple.com/app/pdf-invoice-maker-estimates/id1435778692?mt=8"><img alt="Download on the App Store" title="Download on the App Store" src="https://assets.invoicehome.com/assets/appstore.en-db46d2f467c3f42080850adf2f2b30d458a11d1fb6277bab234e10d8ea127c31.png" width="131" height="44" /></a>
  </div>
</div>

      <img alt="BD" src="https://assets.invoicehome.com/assets/flags/flags-iso/flat/64/BD.png" width="32" height="32" />&nbsp;&nbsp;Bangladesh&nbsp;&nbsp;·&nbsp;&nbsp;Copyright © 2026&nbsp;&nbsp;·&nbsp;&nbsp;Invoice Home Inc.

    </div>
  </div>

    <div class="row text-center mt-2">
      <div class="col">
        C / 1213
      </div>
    </div>

</footer>


        </div>

      </div>


    </div>

    <script src="https://assets.invoicehome.com/assets/application-3bdab20f594ec16375e1b1837fd47af20a2cd4c5961126c79dfa45b8da09d62c.js"></script>

  </body>

</html>