<?php
declare(strict_types=1);
require_once __DIR__ . "/../../includes/auth.php";
requireAuth();
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('/purchase_order.php');
verifyCsrfToken(requestString('_csrf','',64));
$user=currentUser();
$orderDate=requestDate('order_date',date('Y-m-d')) ?? date('Y-m-d');
$paymentTerms=requestString('payment_terms','',100); $currency=requestString('currency','USD',10); $incoterms=requestString('incoterms','',50); $validityPeriod=requestString('validity_period','',50);
$buyerName=requestString('buyer_name','',100); $buyerEmail=requestString('buyer_email','',100); $buyerPhone=requestString('buyer_phone','',50);
$supplierCompany=requestString('supplier_company','',100); $supplierAddress=requestString('supplier_address','',1000); $supplierTel=requestString('supplier_tel','',50); $supplierFax=requestString('supplier_fax','',50); $supplierEmail=requestString('supplier_email','',100); $supplierAttn=requestString('supplier_attn','',100);
$shipToCompany=requestString('ship_to_company','',100); $shipToContact=requestString('ship_to_contact','',100); $shipToAddress=requestString('ship_to_address','',1000); $shipToTel=requestString('ship_to_tel','',50); $remarksTerms=requestString('remarks_terms','',2000);
$itemNos=requestArray('item_no'); $partNos=requestArray('part_no'); $descriptions=requestArray('description'); $qtys=requestArray('qty'); $units=requestArray('unit'); $dcs=requestArray('dc'); $prices=requestArray('price'); $deliveryDates=requestArray('delivery_date');
if($supplierCompany===''){ setFlash('danger','Supplier company is required.'); redirect('/purchase_order.php'); }
if(!arrayCountsMatch($itemNos,$partNos,$descriptions,$qtys,$units,$dcs,$prices,$deliveryDates)) throw new RuntimeException('Invalid purchase order rows.');
$items=[]; $totalAmount=0.0; for($i=0;$i<count($descriptions);$i++){ $partNo=clampText((string)($partNos[$i]??''),100); $desc=clampText((string)($descriptions[$i]??''),255); $qty=is_numeric($qtys[$i]??null)?(float)$qtys[$i]:0.0; $unit=clampText((string)($units[$i]??'PCS'),20); $dc=clampText((string)($dcs[$i]??''),50); $price=is_numeric($prices[$i]??null)?(float)$prices[$i]:0.0; $deliveryDate=parseDateValue($deliveryDates[$i]??null,null); if($desc===''||$qty<=0||$price<0) continue; $line=$qty*$price; $totalAmount+=$line; $items[]=['description'=>$desc,'quantity'=>$qty,'unit'=>$unit,'dc'=>$dc,'unit_price'=>$price,'line_total'=>$line,'part_no'=>$partNo,'delivery_date'=>$deliveryDate]; }
if(!$items){ setFlash('danger','Add at least one valid item.'); redirect('/purchase_order.php'); }
$poNumber=generateDocumentNumber($pdo,(int)$user['id'],'purchase_order'); $docToken=dbHasColumn($pdo,'purchase_orders','doc_token')?generateUuid():null;
$pdo->beginTransaction(); try {
$columns=['po_number','vendor_id','user_id','po_date','total_amount','pdf_path','payment_terms','currency','incoterms','validity_period','buyer_name','buyer_email','buyer_phone','supplier_company','supplier_address','supplier_tel','supplier_fax','supplier_email','supplier_attn','ship_to_company','ship_to_contact','ship_to_address','ship_to_tel','remarks_terms'];
$params=[':po_number'=>$poNumber,':vendor_id'=>null,':user_id'=>(int)$user['id'],':po_date'=>$orderDate,':total_amount'=>$totalAmount,':pdf_path'=>'',':payment_terms'=>$paymentTerms,':currency'=>$currency,':incoterms'=>$incoterms,':validity_period'=>$validityPeriod,':buyer_name'=>$buyerName,':buyer_email'=>$buyerEmail,':buyer_phone'=>$buyerPhone,':supplier_company'=>$supplierCompany,':supplier_address'=>$supplierAddress,':supplier_tel'=>$supplierTel,':supplier_fax'=>$supplierFax,':supplier_email'=>$supplierEmail,':supplier_attn'=>$supplierAttn,':ship_to_company'=>$shipToCompany,':ship_to_contact'=>$shipToContact,':ship_to_address'=>$shipToAddress,':ship_to_tel'=>$shipToTel,':remarks_terms'=>$remarksTerms];
if(dbHasColumn($pdo,'purchase_orders','doc_token')){ $columns[]='doc_token'; $params[':doc_token']=$docToken; }
if(dbHasColumn($pdo,'purchase_orders','status')){ $columns[]='status'; $params[':status']='draft'; }
if(dbHasColumn($pdo,'purchase_orders','last_edited_by')){ $columns[]='last_edited_by'; $params[':last_edited_by']=(int)$user['id']; }
if(dbHasColumn($pdo,'purchase_orders','last_edited_at')){ $columns[]='last_edited_at'; $params[':last_edited_at']=date('Y-m-d H:i:s'); }
$placeholders=array_map(fn($c)=>':'.$c,$columns); $sql='INSERT INTO purchase_orders ('.implode(', ',$columns).') VALUES ('.implode(', ',$placeholders).')'; $stmt=$pdo->prepare($sql); $stmt->execute($params); $poId=(int)$pdo->lastInsertId();
$itemStmt=$pdo->prepare('INSERT INTO purchase_order_items (purchase_order_id, description, quantity, unit_price, line_total, part_no, unit, dc, delivery_date) VALUES (:purchase_order_id,:description,:quantity,:unit_price,:line_total,:part_no,:unit,:dc,:delivery_date)'); foreach($items as $item){ $itemStmt->execute([':purchase_order_id'=>$poId,':description'=>$item['description'],':quantity'=>$item['quantity'],':unit_price'=>$item['unit_price'],':line_total'=>$item['line_total'],':part_no'=>$item['part_no'],':unit'=>$item['unit'],':dc'=>$item['dc'],':delivery_date'=>$item['delivery_date']]); }
auditLog($pdo,'purchase_order',$poId,$poNumber,$docToken,'created',['status'=>'draft','supplier_company'=>$supplierCompany,'total_amount'=>$totalAmount]);
$pdo->commit(); setFlash('success',"Purchase order {$poNumber} saved successfully."); redirect('/modules/purchase_orders/view.php?id='.$poId);
} catch(Throwable $e){ if($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
$docToken = uuidV4();