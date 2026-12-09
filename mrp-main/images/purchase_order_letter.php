<?php 
include("../connect/koneksi.php");
include("bahasainggris.php");
include("../class/html2pdf/_tcpdf_5.0.002/fonts/symbol.php");
session_start();

	date_default_timezone_set('Asia/Jakarta');
	$user_name = $_SESSION['sita_user_name'];

	$sql_users = "select a.nik, a.full_name, b.username, c.department, d.position, a.photo from man_power a ";
	$sql_users .= "inner join users b on a.nik = b.nik ";
	$sql_users .= "inner join r_department c on a.id_department = c.id_department ";
	$sql_users .= "inner join r_position d on a.id_position = d.id_position ";
	$sql_users .= "where b.username = '".$user_name."'";
	
	$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
	$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
	$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'soc_code';
	$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
	$offset = ($page-1)*$rows;
	$result = array();

	
	$doc_no = isset($_REQUEST['doc_no']) ? strval($_REQUEST['doc_no']) : '';
	
	
	include("../connect/koneksi.php");
	
	$sql = pg_query("select distinct a.last_update, a.doc_no, a.po_rev, a.po_date, b.currency, c.nama_supplier, c.alamat_supplier, c.nm_contact_person1, a.notes, a.payterm, b.ft_subtotal, b.ft_disc, b.ft_vat, b.ft_dp, b.ft_grandtot
from po_master a left join po_detail b
on a.po_no=b.po_no
and a.doc_no=b.doc_no
left join master_supplier c
on a.kode_supplier=c.kode_supplier
where a.doc_no='$doc_no'");

	$sql_dtl = pg_query("select distinct b.part_no, b.part_name, a.request_date, a.po_date, b.currency, b.price, b.subtotal, b.qty, b.disc, a.ket_satuan,
a.editpartno, a.editpartname, editreqdate, a.editqty, a.editprice, a.editdisc, a.editsubtot
from po_master a left join po_detail b
on a.po_no=b.po_no
and a.doc_no=b.doc_no
left join master_supplier c
on a.kode_supplier=c.kode_supplier
where a.doc_no='$doc_no'
and a.status_use=true");
//$po = pg_fetch_assoc($sql);

	$nourut=1;
	$no = array();
	$part_no = array();
	$part_name = array();
	$del_date = array();
	$qty = array();
	$satuan = array();
	$currency = array();
	$price = array();
	$disc = array();
	$amount = array();
	while($row = pg_fetch_assoc($sql_dtl)){
		//echo $row['editqty'];
		if ($row['editpartno']=='t') {
		
			$sym = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym = '';
			//echo "ini sym ".$sym;
		}

		if ($row['editpartname']=='t') {
			$sym1 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym1 = '';
		}
		
		if ($row['editreqdate']=='t') {
			$sym2 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym2 = '';
		}

		if ($row['editqty']=='t') {
			$sym3 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym3 = '';
		}

		if ($row['editprice']=='t') {
			$sym4 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym4 = '';
		}

		if ($row['editdisc']=='t') {
			$sym5 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym5 = '';
		}

		if ($row['editsubtot']=='t') {
			$sym6 = "<img src='../images/delta.png' alt='#' style='width:10px; height:10px;'/>";
		}else{
			$sym6 = '';
		}

		//echo "ini sym3".$sym3;
		if (trim($row['currency'])!='') {
			$uang=$row['currency'];
		}
		if (trim($row['currency'])=='IDR') {
			array_push($price, $sym4.' '.number_format($row['price'],0));
			array_push($amount, $sym6.' '.number_format($row['subtotal'],0));
			$muang = 'RUPIAH';
		}
		if (trim($row['currency'])=='USD') {
			array_push($price, $sym4.' '.number_format($row['price'],5));
			array_push($amount, $sym6.' '.number_format($row['subtotal'],5));
			$muang = 'DOLLAR';
		}
		if (trim($row['currency'])=='JPY') {
			array_push($price, $sym4.' '.number_format($row['price'],2));
			array_push($amount, $sym6.' '.number_format($row['subtotal'],2));
			$muang = 'YEN';
		}
		if (trim($row['currency'])=='SGD') {
			array_push($price, $sym4.' '.number_format($row['price'],4));
			array_push($amount, $sym6.' '.number_format($row['subtotal'],4));
			$muang = 'DOLLAR SG';
		}
		if (trim($row['currency'])=='') {
			array_push($price, $sym4.' '.number_format($row['price'],0));
			array_push($amount, $sym6.' '.number_format($row['subtotal'],0));
			$muang = '';
		}
		array_push($no, $nourut);
		array_push($part_no, $row['part_no'].' '.$sym);
		array_push($part_name, $row['part_name'].' '.$sym1);
		array_push($del_date, $row['request_date'].' '.$sym2);
		array_push($qty, $sym3.' '.$row['qty']);
		//array_push($price, $row['price']);
		array_push($currency, $row['currency']);
		array_push($disc, $row['disc'].' '.$sym5);
		//array_push($amount, $row['subtotal']);
		array_push($satuan, $row['ket_satuan']);
		$nourut++;
	}
	$total=count($part_no);

	$nou='';
	$brg='';
	$nmbrg='';
	$deliv='';
	$qtybrg='';
	$uom='';
	$cur='';
	$hrg='';
	$dis='';
	$subtot='';
	for ($i=0; $i < $total; $i++) { 
		
		$nou .=$no[$i].'<br/>';
		$brg .=$part_no[$i].'<br/>';
		$nmbrg .=$part_name[$i].'<br/>';
		$deliv .=$del_date[$i].'<br/>';
		$qtybrg .=$qty[$i].'<br/>';
		$uom .= $satuan[$i].'<br />';
		$cur.=$currency[$i].'<br/>';
		$hrg .=$price[$i].'<br/>';
		$dis .=$disc[$i].'<br/>';
		$subtot .=$amount[$i].'<br/>';
	}


	//'&Delta;'€


	$po = pg_fetch_assoc($sql);
	$gtot =floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']));
if (trim($po['currency'])=='IDR') {
	$subtotal=number_format($po['ft_subtotal'],0);
	$disc=number_format(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']),0);
	$vat=number_format($po['ft_vat'],0);
	$dp=number_format($po['ft_dp'],0);
	$grandtot=number_format(floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal'])),0);
	//$muang = 'RUPIAH';
}

if (trim($po['currency'])=='USD') {
	$subtotal=number_format($po['ft_subtotal'],5);
	$disc=number_format(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']),5);
	$vat=number_format($po['ft_vat'],5);
	$dp=number_format($po['ft_dp'],5);
	$grandtot=number_format(floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal'])),5);
	//$muang = 'DOLLAR';
}


if (trim($po['currency'])=='JPY') {
	$subtotal=number_format($po['ft_subtotal'],2);
	$disc=number_format(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']),2);
	$vat=number_format($po['ft_vat'],2);
	$dp=number_format($po['ft_dp'],2);
	$grandtot=number_format(floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal'])),2);
	//$muang = 'YEN';
}

if (trim($po['currency'])=='SGD') {
	$subtotal=number_format($po['ft_subtotal'],4);
	$disc= number_format(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']),4);
	$vat=number_format($po['ft_vat'],4);
	$dp=number_format($po['ft_dp'],4);
	$grandtot=number_format(floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal'])),4);
	//$muang = 'DOLLAR SG';
}
if (trim($po['currency'])=='') {
	$subtotal=number_format($po['ft_subtotal'],0);
	$disc= number_format(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal']),0);
	$vat=number_format($po['ft_vat'],0);
	$dp=number_format($po['ft_dp'],0);
	$grandtot=number_format(floatval($po['ft_grandtot'])-(floatval($po['ft_disc']/100)*floatval($po['ft_subtotal'])),0);
	//$muang = '';
}

	$query_users = pg_query($sql_users);
	//$query = pg_query($sql);
	$row_users = pg_fetch_array($query_users);
	$date=date("d M y / H:i:s",time());
	
$content = "
	<style> 
		table {
			border-collapse: collapse;
			padding:4px;
			font-size:11px;
		}
		table, th, td {
			border: 1px solid black;
			line-height:20px;	
		}
	</style>
	<page>
	<div style='position:absolute;margin-top:30px;'>
		<img src='../images/logo/logo_AI.png' alt='#' style='width:170px; height:70px;'/>
	</div>	
	<div style='position:absolute;margin:30px 0 0 180px; font-size:13px; width:400px;'>
		JL. KH. Noer Ali Duta Permai Block C IV No.9-12<br/>
		Jakasampurna, Bekasi Barat. Kota Bekasi - Jawa Barat. 17145<br/>
		Telp.:(62-21)88963777 <br/>
		Fax. :(62-21)88854242
	</div>

	<div style='position:absolute;margin:30px 0 0 790px; font-size:13px; width:130px;'>
		<!--<img src='../images/logo/anab.png' alt='#' style='width:50px; height:50px; padding:4px;'/>
		<img src='../images/logo/bsi.jpg' alt='#' style='width:50px; height:50px; padding:4px;'/>-->
		<img src='../images/logo/ANAB-BSIblack.jpg' alt='#' style='width:130px; height:56px;'/>
	</div>

	<div style='position:absolute;margin-top:40px;margin-left:930px;font-size:11px;'>
			Bekasi, ".$date."<br/>Print By : ".$user_name."<br/><span style='font-size:13px;'>FM-PPIC-0006-01</span>		
	</div>

	<div style='margin-top:78px'>
		<div>
			<p align='center'><u><strong><span style='font-size:27px;'>PURCHASE ORDER</span></strong></u>
			<br/><strong><span style='font-size:20px;'>No. : $doc_no</span></strong></p>
		</div>

		<div style='position:absolute; width:100px; text-align:center; margin-left:490px; margin-top:170px;'>
			<strong><span style='font-size:14px;'>REVISE :".$po['po_rev']."</span></strong>
		</div>

		<div style='position:absolute; width:400px; margin-top:130px;'>
			<p style='line-height:20px;'>DATE : ".strtoupper(date("d F Y", strtotime($po['po_date'])))."<br/>
			SUPPLIER :<br/>
			".$po['nama_supplier']."<br/>
			".$po['alamat_supplier']."<br/>
			ATTN :".$po['nm_contact_person1']."<br/>
			</p>
		</div>
		<div style='position:absolute; margin:150px 0 0 800px; font-size:13px; height:70px; width:280px; border:1px solid black;'>
			<span style='padding:5px;'>NOTE :".$po['notes']."</span>
		</div>

		<div style='position:absolute; margin-top:250px;'>
			<span><em>Please send goods as listed below :</em></span>
			<table>
				<thead>
					<tr>
						<th valign='middle' align='center' style='width:20px;height:20px;'>NO</th>
						<th valign='middle' align='center' colspan=2 style='width:130px;height:20px;'>PART NO</th>
						<th valign='middle' align='center' style='width:350px;height:20px;'>PART NAME</th>
						<th valign='middle' align='center' style='width:110px;height:20px;'>DELIVERY DATE</th>
						<th valign='middle' align='center' colspan=2 style='width:80px;height:20px;'>QUANTITY</th>
						<th valign='middle' align='center' colspan=2 style='width:100px;height:20px;'>UNIT PRICE</th>
						<th valign='middle' align='center' style='width:80px;height:20px;'>DISC %</th>
						<th valign='middle' align='center' colspan=2 style='width:100px;height:20px;'>AMOUNT</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td align='center' style='font-size:12px; width:20px;height:220px;'>".$nou."</td>
						<td align='left' style='font-size:12px; border-right:none; width:130px; height:220px;'>$brg</td>
						<td align='left' style='font-size:12px; width:0px; height:220px;'></td>
						<td align='left' style='font-size:12px; width:350px;height:220px;'>$nmbrg</td>
						<td align='center' style='font-size:12px; width:110px;height:220px;'>$deliv</td>
						<td align='right' style='font-size:12px; border-right:none; width:40px;height:220px;'>$qtybrg</td>
						<td align='center' style='font-size:12px; width:50px;height:220px;'>$uom</td>
						<td align='left' style='font-size:12px; border-right:none; width:30px;height:220px;'>$cur</td>
						<td align='right' style='font-size:12px; width:80px;height:220px;'>$hrg</td>
						<td align='center' style='font-size:12px; width:50px;height:220px;'>$dis</td>
						<td align='left' style='font-size:12px; border-right:none; width:10px; height:220px;'>$cur</td>
						<td align='right' style='font-size:12px; width:90px;height:220px;'>$subtot</td>
					</tr>
					<tr>
						<td valign='middle' colspan=7 rowspan=4 style='line-height:15px;'>The Important notes for delivery:<br/>
						1. Delivery of Items which not suitable as order will be reject<br/>
						2. Delivey document must be included Purchase Order Number<br/>
						3. The original delivery document must be attached to Invoice<br/>
						4. Payment term ".$po['payterm']." after invoice received</td>
						<td valign='middle' align='left' colspan=3 style='height:15px;'>SUBTOTAL</td>
						<td style='border-right:none; ' valign='middle' align='left'>$uang</td>
						<td valign='middle' align='right'>$subtotal</td>
					</tr>
					<tr>
						
						<td valign='middle' align='left' colspan=3 style='height:15px; border-left:none;'>DISC% (".$po['ft_disc']."%)</td>
						<td style='border-right:none; ' valign='middle' align='left'>$uang</td>
						<td valign='middle' align='right'>$disc</td>
					</tr>
					<tr>
						
						<td valign='middle' align='left' colspan=3 style='height:15px; border-left:none;'>VAT</td>
						<td style='border-right:none; ' valign='middle' align='left'>$uang</td>
						<td valign='middle' align='right'>$vat</td>
					</tr>
					<tr>
						
						<td valign='middle' align='left' colspan=3 style='height:15px; border-left:none;'>DOWNPAYMENT</td>
						<td style='border-right:none; 'valign='middle' align='left'>$uang</td>
						<td valign='middle' align='right'>$dp</td>
					</tr>
					<tr>
						<td valign='middle' align='left' colspan=7><em>AMOUNT : ".strtoupper(convertNum($gtot))." $uang</em></td>
						<td valign='middle' align='left' colspan=3 style='height:15px;'>GRANDTOTAL</td>
						<td style='border-right:none; 'valign='middle' align='left' >$uang</td>
						<td valign='middle' align='right'>$grandtot</td>
					</tr>
					<tr>
						<td valign='middle' align='center' colspan=3 style='height:15px;'>RECEIVED</td>
						<td colspan=2 rowspan=3><div style='margin-left:400px'><br/>Distribution :<br/>Original :Finance<br/>Copy 1 :Logistic</div></td>
						<td valign='middle' align='center' colspan=3>APPROVED</td>
						<td valign='middle' align='center' colspan=2>VERIFY</td>
						<td colspan=2 valign='middle' align='center' >SUBMIT</td>
					</tr>
					<tr>
						<td colspan=3 style='height:50px'></td>
						<td colspan=3></td>
						<td colspan=2></td>
						<td colspan=2></td>
					</tr>
					<tr>
						<td valign='middle' align='center' colspan=3 style='height:15px'>".$po['nama_supplier']."</td>
						<td valign='middle' align='center' colspan=3>MANAGER</td>
						<td valign='middle' align='center' colspan=2>SUPERVISOR</td>
						<td colspan=2 valign='middle' align='center'>STAFF</td>
					</tr>
				</tbody>
			</table>
		</div>
		";
		/*$content .= "
		<thead align='' style='display: table-header-group'>

			<tr>
    			<th valign='middle' align='center' style='width:20px;height:20px;'>No</th>
    			<th valign='middle' align='center' style='width:100px;height:20px;'>PO No</th>
    			<th valign='middle' align='center' style='width:70px;height:20px;'>PO Date</th>
    			<th valign='middle' align='center' style='width:80px;height:20px;'>Req Date</th>
    			<th valign='middle' align='center' style='width:80px;height:20px;'>Supplier Name</th>
    			<th valign='middle' align='center' style='width:100px;height:20px;'>Payment term</th>
				<th valign='middle' align='center' style='width:100px;height:20px;'>Grand Total</th>
				<th valign='middle' align='center' style='width:80px;height:20px;'>Category</th>
				<th valign='middle' align='center' style='width:70px;height:20px;'>PO Type</th>
				<th valign='middle' align='center' style='width:70px;height:20px;'>Note</th>
				<th valign='middle' align='center' style='width:70px;height:20px;'>PO Status</th>
				<th valign='middle' align='center' style='width:70px;height:20px;'>User</th>
				<th valign='middle' align='center' style='width:70px;height:20px;'>Receipt Status</th>
   			</tr>
   			</thead>";

while($row=pg_fetch_assoc($sql))
{
$content .= "
	<tr>
		<td valign='middle' align='center' style='font-size:12px;'>".$nourut."</td>
		<td valign='middle' style='font-size:12px;'>".$row['doc_no']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['po_date']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['request_date']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['nama_supplier']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['payterm']."</td>
		<td valign='middle' align='right' style='font-size:12px;'>".number_format($row['ft_grandtot'],2)."</td>
		<td valign='middle' style='font-size:12px;'>".$row['ket_kategori']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['po_type']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['notes']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['status']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['user_entry']."</td>
		<td valign='middle' style='font-size:12px;'>".$row['receipt_status']."</td>
	</tr>
	";
	$nourut++;
}
*/
$content .= "</div></page>";
//echo $content;
   require_once(dirname(__FILE__).'/../class/html2pdf/html2pdf.class.php');
    $html2pdf = new HTML2PDF('L','A4','en', true, 'UTF-8');
    //$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    //$fontname = $pdf->addTTFfont('../class/html2pdf/_tcpdf_5.0.002/fonts/symbol.php', 'TrueTypeUnicode', '', 32);
    $html2pdf->addFont('symbol', '', '../class/html2pdf/_tcpdf_5.0.002/fonts/symbol.php');
    $html2pdf->pdf->SetTitle('Prchase Order Letter');
    $html2pdf->WriteHTML($content, false);
    $html2pdf->Output('purchase_order_letter.pdf');

?>