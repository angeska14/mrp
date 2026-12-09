<?php

set_time_limit(0);
ini_set("memory_limit", -1);
session_start();
include("../connect/koneksi.php");
$periode = trim($_REQUEST['period']);
$revision = intval($_REQUEST['revision']);
$act = $_REQUEST['act'];
$data_awal = array();
if ($periode != '') {
    if ($act == 'generate') {
        $delbom = "delete from breakdown_bom where revision = $revision 
        and trim(periode) = '$periode' ";
        $deletebom = mysqli_query($dbcon,$delbom);
        $arrlist_mrp = array();
        $arrdata = array();
        $query = "select period,revision,assy_no,b.bom_component_no,bom_qpa,
        sum(qty*bom_qpa) as result from work_order a 
        join mst_bom b on trim(a.assy_no) = trim(b.bom_item_no)
        where period = '$periode' and revision = $revision
        group by period,revision,assy_no,b.bom_component_no ";
        // die($query);
          $rs = mysqli_query($dbcon,$query);
          while ($row = mysqli_fetch_object($rs)) { 
             $arrdata['period'] = $row->period;
             $arrdata['revision'] = $row->revision;
             $arrdata['bom_item_no'] = $row->assy_no;
             $arrdata['bom_component_no'] = $row->bom_component_no;
             $arrdata['bom_qpa'] = $row->bom_qpa;
             $arrdata['result'] = $row->result;
             $arrdata['tipe'] ='wo';
             array_push($arrlist_mrp, $arrdata);
        }

        $delfc = "delete from breakdown_fc where revision = $revision 
        and trim(periode) = '$periode' ";
        $deletefc = mysqli_query($dbcon,$delfc);
        $arrlist_fc = array();
        $arrdata = array();
        $query = "select a.periode, a.revision, bom_component_no,bom_qpa,
            sum(fc1 * bom_qpa) as fc1,
            sum(fc2 * bom_qpa) as fc2,
            sum(fc3 * bom_qpa) as fc3,
            sum(fc4 * bom_qpa) as fc4,
            sum(fc5 * bom_qpa) as fc5,
            sum(fc6 * bom_qpa) as fc6,
            sum(fc7 * bom_qpa) as fc7,
            sum(fc8 * bom_qpa) as fc8,
            sum(fc9 * bom_qpa) as fc9,
            sum(fc10 * bom_qpa) as fc10,
            sum(fc11 * bom_qpa) as fc11,
            sum(fc12 * bom_qpa) as fc12
            from forecast_customer a
            join mst_bom b on trim(b.bom_item_no) = trim(a.item_no)
            where periode = '$periode' and revision = $revision
            group by a.periode, a.revision, bom_component_no";
          $rs = mysqli_query($dbcon,$query);
          while ($row = mysqli_fetch_object($rs)) { 
             $arrdata['period'] = $row->periode;
             $arrdata['revision'] = $row->revision;
             $arrdata['bom_component_no'] = $row->bom_component_no;
             $arrdata['need1'] = isset($row->fc1) ? $row->fc1 : 0 ;
             $arrdata['need2'] = isset($row->fc2) ? $row->fc2 : 0 ;
             $arrdata['need3'] = isset($row->fc3) ? $row->fc3 : 0 ;
             $arrdata['need4'] = isset($row->fc4) ? $row->fc4 : 0 ;
             $arrdata['need5'] = isset($row->fc5) ? $row->fc5 : 0 ;
             $arrdata['need6'] = isset($row->fc6) ? $row->fc6 : 0 ;
             $arrdata['need7'] = isset($row->fc7) ? $row->fc7 : 0 ;
             $arrdata['need8'] = isset($row->fc8) ? $row->fc8 : 0 ;
             $arrdata['need9'] = isset($row->fc9) ? $row->fc9 : 0 ;
             $arrdata['need10'] = isset($row->fc10) ? $row->fc10 : 0 ;
             $arrdata['need11'] = isset($row->fc11) ? $row->fc11 : 0 ;
             $arrdata['need12'] = isset($row->fc12) ? $row->fc12 : 0 ;
             $arrdata['tipe'] ='fc';
             array_push($arrlist_fc, $arrdata);
        }
        $delic = "delete from breakdown_unconvertwo where revision = $revision 
        and trim(periode) = '$periode' ";
        // die($delic);
        $deleteic = mysqli_query($dbcon,$delic);
        $arrlist_ic = array();
        $arrdata = array();
        $query = "select a.period, a.revision, bom_component_no,bom_item_no,bom_qpa,
        bom_uom,sum(bom_qpa * qty) as qty from unc_work_order a
        join mst_item b on trim(a.assy_no) = trim(b.item_no)
        join mst_bom c on trim(b.item_no) = trim(c.bom_item_no)
        where period = '$periode' and revision = $revision  
        group by a.period, a.revision, bom_component_no,bom_qpa,bom_item_no,
        bom_uom";
          $rs = mysqli_query($dbcon,$query);
          while ($row = mysqli_fetch_object($rs)) { 
             $arrdata['period'] = $row->period;
             $arrdata['revision'] = $row->revision;
             $arrdata['bom_component_no'] = $row->bom_component_no;
             $arrdata['bom_item_no'] = $row->bom_item_no;
             $arrdata['bom_qpa'] = $row->bom_qpa;
             $arrdata['qty'] = $row->qty;
             $arrdata['bom_uom'] = $row->bom_uom;
             $arrdata['tipe'] ='ic';
             array_push($arrlist_ic, $arrdata);
        }       
        echo json_encode(array(
            'total_data_mrp' => count($arrlist_mrp), 'data_mrp' => $arrlist_mrp,
            'total_data_fc' => count($arrlist_fc), 'data_fc' => $arrlist_fc,
            'total_data_ic' => count($arrlist_ic), 'data_ic' => $arrlist_ic            
        )); 
    } else if ($act == 'calculating') {
        $delCal = "delete from mrp_result where revision = $revision 
        and trim(periode) = '$periode' ";
        $deleteCal = mysqli_query($dbcon,$delCal);
        $arrlist_Cal = array();
        $arrdata = array();
        $query = "select '$periode' as periode, $revision as  revision, a.item_no,
        item_spesification, coalesce(moq,0) as moq,coalesce(mpq,0) as mpq,
        coalesce(qty,0) as qty_unconverted_pr,
        coalesce(a.leadtime,0) as leadtime, coalesce(quantity_os,0) as quantity_os,
        coalesce(stock,0) as stock, coalesce(d.result,0) as result, 
        coalesce(b.result,0) as need, coalesce(need1,0) as need1, 
        coalesce(need2,0) as need2,
        coalesce(need3,0) as need3, coalesce(need4,0) as need4, coalesce(need5,0) as need5,
        coalesce(need6,0) as need6, coalesce(need7,0) as need7, coalesce(need8,0) as need8,
        coalesce(need9,0) as need9, coalesce(need10,0) as need10, 
        coalesce(need11,0) as need11,
        coalesce(need12,0) as need12, coalesce(qty_m1,0) as qty_m1,
        coalesce(qty_m2,0) as qty_m2,
        coalesce(qty_m3,0) as qty_m3 
        from mst_item a 
        left join (
            SELECT periode,revision,componen_no,qpa,operation,sum(result) as result  
            FROM breakdown_bom 
            where periode = '$periode'  and revision = $revision
            group by periode,revision,componen_no,operation            
        ) b on trim(a.item_no) = trim(b.componen_no) 
        left join (
             select component_no,periode,revision,need1 ,need2, need3, need4, need5 , need6,
             need7, need8 , need9, need10, need11, need12 
             from breakdown_fc 
             where periode = '$periode'  and revision = $revision
             group by component_no,periode,revision 
        ) c on trim(c.component_no) = trim(a.item_no) 
        left join (
              SELECT component_no,qpa,sum(result) as result,periode,revision 
              FROM breakdown_unconvertwo
              where periode = '$periode'  and revision = $revision
              group by component_no,periode,revision
        ) d on trim(a.item_no) = trim(d.component_no) 
        left join mst_supplier_contract e on b.componen_no = e.component_no 
        left join (
            SELECT periode,revision,component_no,sum(quantity_os) as quantity_os 
            FROM os_supplier 
            where periode = '$periode'  and revision = $revision
            group by periode,revision,component_no
        ) f on trim(a.item_no) = trim(f.component_no) 
        left join (
            SELECT periode,revision,item_no,stock  FROM raw_material_stock 
            where periode = '$periode'  and revision = $revision
            group by periode,revision,item_no
        ) g on trim(a.item_no) = trim(g.item_no) 
        left join (
            SELECT period,revision,component_no,qty_m3, qty_m2,qty_m1 
            FROM issued_component
            where period = '$periode'  and revision = $revision
            group by period,revision,component_no
        ) h on trim(h.component_no) = trim(a.item_no) 
        left join (
            SELECT periode,revision,component_no,sum(qty) as qty FROM unconverted_pr
            where periode = '$periode'  and revision = $revision
            group by periode,revision,component_no
        ) i on trim(i.component_no) = trim(a.item_no)";
                    // die($query);
          $rs = mysqli_query($dbcon,$query);
          while ($row = mysqli_fetch_object($rs)) { 
             $arrdata['period'] = $row->periode;
             $arrdata['revision'] = $row->revision;
             $arrdata['component_no'] = $row->item_no;
             $arrdata['moq'] = isset($row->moq) ? $row->moq : 0 ;
             $arrdata['mpq'] = isset($row->mpq) ? $row->mpq : 0 ;             
             $arrdata['item_spesification'] = $row->item_spesification;
             $arrdata['leadtime'] = isset($row->leadtime) ? $row->leadtime : 0 ; 
             $arrdata['quantity_os'] = isset($row->quantity_os) ? $row->quantity_os : 0 ; 
             $arrdata['stock'] =  isset($row->stock) ? $row->stock : 0 ; 
             $arrdata['os_supply'] =  isset($row->result) ? $row->result : 0 ;     
             $arrdata['need'] =  isset($row->need) ? $row->need : 0 ;
             $arrdata['need1'] =  isset($row->need1) ? $row->need1 : 0 ;              
             $arrdata['need2'] =  isset($row->need2) ? $row->need2 : 0 ;              
             $arrdata['need3'] =  isset($row->need3) ? $row->need3 : 0 ;              
             $arrdata['need4'] =  isset($row->need4) ? $row->need4 : 0 ;              
             $arrdata['need5'] =  isset($row->need5) ? $row->need5 : 0 ;              
             $arrdata['need6'] =  isset($row->need6) ? $row->need6 : 0 ;              
             $arrdata['need7'] =  isset($row->need7) ? $row->need7 : 0 ;              
             $arrdata['need8'] =  isset($row->need8) ? $row->need8 : 0 ;              
             $arrdata['need9'] =  isset($row->need9) ? $row->need9 : 0 ;              
             $arrdata['need10'] =  isset($row->need10) ? $row->need10 : 0 ;              
             $arrdata['need11'] =  isset($row->need11) ? $row->need11 : 0 ;              
             $arrdata['need12'] =  isset($row->need12) ? $row->need12 : 0 ;
             $arrdata['qty_m1'] =  isset($row->qty_m1) ? $row->qty_m1 : 0 ;
             $arrdata['qty_m2'] =  isset($row->qty_m2) ? $row->qty_m2 : 0 ;
             $arrdata['qty_m3'] =  isset($row->qty_m3) ? $row->qty_m3 : 0 ;
             $arrdata['qty_unconverted_pr'] =  isset($row->qty_unconverted_pr) ? $row->qty_unconverted_pr : 0 ;             
                                                    
             array_push($arrlist_Cal, $arrdata);
        }
        echo json_encode(array(
            'total_data_Cal' => count($arrlist_Cal), 'data_Cal' => $arrlist_Cal
        )); 
    }
} else {
    echo json_encode("periode kosong");
}     

?>