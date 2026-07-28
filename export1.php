<?php
 include('connection.php');
 $sql="select * from stud_reg_temp order by total_mrk desc";
 $result= mysqli_query($conn,$sql);
 $html='<table><tr><td>Application id</td><td>Student name</td><td>DOB</td><td>Mobile NO</td><td>Gender</td><td>Cast</td><td>HSC Status</td><td>HSC STream</td><td>Intermeidate Status</td><td>ITI Satus</td><td>SSC Status</td><td>SSC Total marks</td><td>SSC Percentage</td><td>HSC Eng</td><td>HSC MAth</td><td>HSC Sci</td><td>Tech Hsc</td><td>HSC Total marks</td><td>HSC Percentage</td><td>Merit List no</td></tr>';

 while($row=mysqli_fetch_assoc($result)){
//$html .='</td><td>'.$row['full_name'].'</td><td>'.$row['total_mrk'].'</td></tr>';
$html .='<tr><td>'.$row['app_id'].'</td><td>'.$row['full_name'].'</td><td>'.$row['dob'].'</td><td>'.$row['mobile'].'</td><td>'.$row['gender'].'</td><td>'.$row['caste'].'</td><td>'.$row['hsc_status'].'</td><td>'.$row['hsc_stream'].'</td><td>'.$row['intermidate_status'].'</td><td>'.$row['iti_status'].'</td><td>'.$row['tech_ssc'].'</td><td>'.$row['total_mrk'].'</td><td>'.$row['ssc_science'].'</td><td>'.$row['ssc_percent'].'</td><td>'.$row['hsc_eng'].'</td><td>'.$row['hsc_math'].'</td><td>'.$row['hsc_science'].'</td><td>'.$row['tech_hsc'].'</td><td>'.$row['hsc_total_mrk'].'</td><td>'.$row['hsc_percent'].'</td><td>'.$row['merit_list'].'</td></tr>';}
 $html .='</table>';

 header('Content-Type:application/xls');
 header('Content-Disposition:attachment;filename=report.xls');

 echo $html;


?>

