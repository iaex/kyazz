<?php
declare(strict_types=1);
require_once __DIR__ . "/../../includes/auth.php";
requireAuth();
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('/invoice.php');
verifyCsrfToken(requestString('_csrf','',64));
$user=currentUser();
$invoiceDate=requestDate('invoice_date',date('Y-m-d')) ?? date('Y-m-d');
$shippingTerms=requestString('shipping_terms','',100); $paymentTerm=requestString('payment_term','',100); $deliveryTerm=requestString('delivery_term','',50);
$customerId=requestInt('customer_id',0,1); $customerAttn=requestString('customer_attn','',100); $customerTel=requestString('customer_tel','',50); $customerEmail=requestString('customer_email','',100);
$companyName=requestString('company_name','Kyazz Electronics Network B.V.',100); $salesPerson=requestString('sales_person','',100); $salesPhone=requestString('sales_phone','',50); $salesEmail=requestString('sales_email','',100);
$bankBeneficiary=requestString('bank_beneficiary','Kyazz Electronics Network B. V.',100); $bankName=requestString('bank_name','ING Bank',100); $bankAddress=requestString('bank_address','Houtplein 9, 2012 DD Haarlem, Netherlands',255); $accountNo=requestString('account_no','NL88 INGB 0116 8810 11',50); $swiftCode=requestString('swift_code','INGBNL2A',20);
$contactTel=requestString('contact_tel','+31208004850',50); $contactEmail=requestString('contact_email','office@kyazz.com',100); $contactWeb=requestString('contact_web','www.kyazz.nl',100);
$itemNos=requestArray('item_no'); $partNos=requestArray('part_no'); $brands=requestArray('brand'); $qtys=requestArray('qty'); $prices=requestArray('price'); $dcs=requestArray('dc'); $lts=requestArray('lt');
if($customerId<=0){ setFlash('danger','Please select a customer.'); redirect('/invoice.php'); }
if(!arrayCountsMatch($itemNos,$partNos,$brands,$qtys,$prices,$dcs,$lts)) throw new RuntimeException('Invalid invoice rows.');
$items=[]; $totalAmount=0.0; for($i=0;$i<count($qtys);$i++){ $partNo=clampText((string)($partNos[$i]??''),100); $brand=clampText((string)($brands[$i]??''),100); $qty=is_numeric($qtys[$i]??null)?(float)$qtys[$i]:0.0; $price=is_numeric($prices[$i]??null)?(float)$prices[$i]:0.0; $dc=clampText((string)($dcs[$i]??''),50); $lt=clampText((string)($lts[$i]??''),50); if($qty<=0||$price<0||($partNo===''&&$brand==='')) continue; $line=$qty*$price; $totalAmount+=$line; $items[]=['description'=>trim($brand.' '.$partNo),'quantity'=>$qty,'unit_price'=>$price,'line_total'=>$line,'part_no'=>$partNo,'brand'=>$brand,'dc'=>$dc,'lt'=>$lt]; }
if(!$items){ setFlash('danger','Add at least one valid item.'); redirect('/invoice.php'); }
$invoiceNumber=generateDocumentNumber($pdo,(int)$user['id'],'invoice'); $docToken=dbHasColumn($pdo,'invoices','doc_token')?generateUuid():null;
$pdo->beginTransaction(); try {
$columns=['invoice_number','customer_id','user_id','invoice_date','total_amount','pdf_path','shipping_terms','payment_term','delivery_term','customer_attn','customer_tel','customer_email','company_name','sales_person','sales_phone','sales_email','bank_beneficiary','bank_name','bank_address','account_no','swift_code','contact_tel','contact_email','contact_web'];
$params=[':invoice_number'=>$invoiceNumber,':customer_id'=>$customerId,':user_id'=>(int)$user['id'],':invoice_date'=>$invoiceDate,':total_amount'=>$totalAmount,':pdf_path'=>'',':shipping_terms'=>$shippingTerms,':payment_term'=>$paymentTerm,':delivery_term'=>$deliveryTerm,':customer_attn'=>$customerAttn,':customer_tel'=>$customerTel,':customer_email'=>$customerEmail,':company_name'=>$companyName,':sales_person'=>$salesPerson,':sales_phone'=>$salesPhone,':sales_email'=>$salesEmail,':bank_beneficiary'=>$bankBeneficiary,':bank_name'=>$bankName,':bank_address'=>$bankAddress,':account_no'=>$accountNo,':swift_code'=>$swiftCode,':contact_tel'=>$contactTel,':contact_email'=>$contactEmail,':contact_web'=>$contactWeb];
if(dbHasColumn($pdo,'invoices','doc_token')){ $columns[]='doc_token'; $params[':doc_token']=$docToken; }
if(dbHasColumn($pdo,'invoices','status')){ $columns[]='status'; $params[':status']='draft'; }
if(dbHasColumn($pdo,'invoices','last_edited_by')){ $columns[]='last_edited_by'; $params[':last_edited_by']=(int)$user['id']; }
if(dbHasColumn($pdo,'invoices','last_edited_at')){ $columns[]='last_edited_at'; $params[':last_edited_at']=date('Y-m-d H:i:s'); }
$placeholders=array_map(fn($c)=>':'.$c,$columns); $sql='INSERT INTO invoices ('.implode(', ',$columns).') VALUES ('.implode(', ',$placeholders).')'; $stmt=$pdo->prepare($sql); $stmt->execute($params); $invoiceId=(int)$pdo->lastInsertId();
$itemStmt=$pdo->prepare('INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total, part_no, brand, dc, lt) VALUES (:invoice_id,:description,:quantity,:unit_price,:line_total,:part_no,:brand,:dc,:lt)'); foreach($items as $item){ $itemStmt->execute([':invoice_id'=>$invoiceId,':description'=>$item['description'],':quantity'=>$item['quantity'],':unit_price'=>$item['unit_price'],':line_total'=>$item['line_total'],':part_no'=>$item['part_no'],':brand'=>$item['brand'],':dc'=>$item['dc'],':lt'=>$item['lt']]); }
auditLog($pdo,'invoice',$invoiceId,$invoiceNumber,$docToken,'created',['status'=>'draft','customer_id'=>$customerId,'total_amount'=>$totalAmount]);
$pdo->commit(); setFlash('success',"Invoice {$invoiceNumber} saved successfully."); redirect('/modules/invoices/view.php?id='.$invoiceId);
} catch(Throwable $e){ if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
$docToken = uuidV4();
