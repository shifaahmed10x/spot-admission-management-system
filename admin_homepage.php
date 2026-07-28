<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>STUDENT RECORD</title>
</head>
<body>
<div class='container'>
	<a href="export.php"><button type='button'> Export</button></a>
	<table >
		<thread>
			<tr>
                <th>Inst. APPLICATION ID</th>
		<th>APPLICATION ID</th>
		<th>FULL NAME</th>
		<th>DOB</th>
		<th>MOBILE</th>
		<th>GENDER</th>
		<th>CASTE CAT</th>
		<th>HSC STATUS</th>
		<th>HSC STREAM</th>
		<th>INTERMIDIATE STATUS</th>
		<th>ITI STAUTS</th>
		<th>SSC STATUS</th>
		<th>SSC ENGLISH</th>
		<th>SSC MATH</th>
		<th>SSC SCIENCE</th>
		<th>TOTAL MARKS</th>
		<th>SSC PERCENTAGE</th> 
                <th>HSC Tech/Non Tech</th>
		<th>HSC ENGLISH</th>
		<th>HSC MATH</th>
		<th>HSC SCIENCE</th>
                <th>HSC TOTAL MARKS</th>
		<th>HSC PERCENTAGE</th>
                <th>MERIT LIST</th>
                <th>HOME DISTRICT </th>
                <th>Seat Type </th>
                 <th>Special Type </th>
		</tr>
		</thread>
		<tbody>
			<?php
include('connection.php');
$sql= "select * from stud_reg_temp order by ssc_percent desc";
$result= mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
	while($row=mysqli_fetch_assoc($result)){?>
<tr>
<td><?php echo $row['inst_appid']?></td>
<td><?php echo $row['app_id']?></td>
<td><?php echo $row['full_name']?></td>
<td><?php echo $row['dob']?></td>
<td><?php echo $row['mobile']?></td>
<td><?php echo $row['gender']?></td>
<td><?php echo $row['caste']?></td>
<td><?php echo $row['hsc_status']?></td>
<td><?php echo $row['hsc_stream']?></td>
<td><?php echo $row['intermidate_status']?></td>
<td><?php echo $row['iti_status']?></td>
<td><?php echo $row['tech_ssc']?></td>
<td><?php echo $row['ssc_eng']?></td>
<td><?php echo $row['ssc_math']?></td>
<td><?php echo $row['ssc_science']?></td>
<td><?php echo $row['total_mrk']?></td>
<td><?php echo $row['ssc_percent']?></td>
<td><?php echo $row['tech_hsc']?></td>
<td><?php echo $row['hsc_eng']?></td>
<td><?php echo $row['hsc_math']?></td>
<td><?php echo $row['hsc_science']?></td>
<td><?php echo $row['hsc_total_mrk']?></td>
<td><?php echo $row['hsc_percent']?></td>
<td><?php echo $row['merit_list']?></td>
<td><?php echo $row['home_district']?></td>
<td><?php echo $row['seat_type']?></td>
<td><?php echo $row['specialtype']?></td>
</tr>
<?php } ?>
<?php } ?>
</tbody>
</table>
</div>
</body>
</html>


