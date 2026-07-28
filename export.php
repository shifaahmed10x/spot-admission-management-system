<?php
 include('connection.php');
 $sql="select * from stud_reg_temp order by ssc_percent desc";
 $result= mysqli_query($conn,$sql);
  $html='<table><tr><td>inst Application id</td><td>Application id</td><td>Student name</td><td>DOB</td><td>Mobile NO</td><td>Gender</td><td>Cast</td><td>HSC Status</td><td>HSC STream</td><td>Intermeidate Status</td><td>ITI Satus</td><td> SSC Status</td><td>SSC Eng</td><td>SSC Math</td><td>SSC Sci</td><td>SSC Total marks</td><td>SSC Percentage</td><td>HSC Tech/NonTech</td><td>HSC Eng</td><td>HSC Math</td><td>HSC Sci</td><td>HSC Total marks</td><td>HSC Percentage</td><td>Merit List no</td><td>Home District</td><td>Seat Type</td><td>Special Type</td></tr>';
 while($row=mysqli_fetch_assoc($result))
{
$html .='<tr><td>'.$row['inst_appid'].'</td><td>'.$row['app_id'].'</td><td>'.$row['full_name'].'</td><td>'.$row['dob'].'</td><td>'.$row['mobile'].'</td><td>'.$row['gender'].'</td><td>'.$row['caste'].'</td><td>'.$row['hsc_status'].'</td><td>'.$row['hsc_stream'].'</td><td>'.$row['intermidate_status'].'</td><td>'.$row['iti_status'].'</td><td>'.$row['tech_ssc'].'</td><td>'.$row['ssc_eng'].'</td><td>'.$row['ssc_math'].'</td><td>'.$row['ssc_science'].'</td><td>'.$row['total_mrk'].'</td><td>'.$row['ssc_percent'].'</td><td>'.$row['tech_hsc'].'</td><td>'.$row['hsc_eng'].'</td><td>'.$row['hsc_math'].'</td><td>'.$row['hsc_science'].'</td><td>'.$row['hsc_total_mrk'].'</td><td>'.$row['hsc_percent'].'</td><td>'.$row['merit_list'].'</td><td>'.$row['home_district'].'</td><td>'.$row['seat_type'].'</td><td>'.$row['specialtype'].'</td></tr>';
}
 $html .='</table>';
 header('Content-Type:application/xls');
 header('Content-Disposition:attachment;filename=report.xls');
 echo $html;
?>

