<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Display</title>
	<style>
		body
		{
			background: #D071f9;
		}
		table
		{
			background: white;
		}
	</style>
</head>
<body>

<?php

include('connection.php');

$query = "SELECT * FROM stud_reg_temp";

$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);

$result = mysqli_fetch_assoc($data);



if($total != 0)
{
	?>



	<table border ="1" cellspacing="7" width="85%">
		<tr>
		<th>FORM NO</th>
		<th>APPLICATION ID</th>
		<th>FULL NAME</th>
		<th>DOB</th>
		<th>MOBILE</th>
		<th>GENDER</th>
		<th>CASTE</th>
		<th>HSC STATUS</th>
		<th>HSC STREAM</th>
		<th>INTERMIDIATE STATUS</th>
		<th>ITI STAUTS</th>
		<th>SSC STATUS</th>
		<th>TECH SSC</th>
		<th>TOTAL MARKS</th>
		<th>SSC PERCENTAGE</th>
		<th>HSC ENGLISH</th>
		<th>HSC MATH</th>
		<th>HSC SCIENCE</th>
		<th>TECH HSC</th>
		<th>HSC TOTAL MARKS</th>
		<th>HSC PERCENTAGE</th>
		<th>VERIFY</th>
	</tr>


	<?php



	while($result = mysqli_fetch_assoc($data))
	{
		echo "<tr>
				<td >".$result["app_form_no"]."</td>
				<td>".$result["app_id"]."</td>
				<td>".$result["full_name"]."</td>
				<td>".$result["dob"]."</td>
				<td>".$result["mobile"]."</td>
				<td>".$result["gender"]."</td>
				<td>".$result["caste"]."</td>
				<td>".$result["hsc_status"]."</td>
				<td>".$result["hsc_stream"]."</td>
				<td>".$result["intermidate_status"]."</td>
				<td>".$result["iti_status"]."</td>
				<td>".$result["ssc_science"]."</td>
				<td>".$result["tech_ssc"]."</td>
				<td>".$result["total_mrk"]."</td>
				<td>".$result["ssc_percent"]."</td>
				<td>".$result["hsc_eng"]."</td>
				<td>".$result["hsc_math"]."</td>
				<td>".$result["hsc_science"]."</td>
				<td>".$result["tech_hsc"]."</td>
				<td>".$result["hsc_total_mrk"]."</td>
				<td>".$result["hsc_percent"]."</td>
				<td><a href=''> verified</a></td>
			</tr>";
	}
	
}
else
{
	echo "No  records found";
}

?>

</table>




































</body>
</html>





















