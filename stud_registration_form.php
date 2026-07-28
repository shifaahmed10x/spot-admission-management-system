<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!---- CSS -->
    <link rel="stylesheet" href="stud_registration_css.css" />
    <!-- Iconscout CSS -->
    <link
      rel="stylesheet"
      href="https://unicons.iconscout.com/release/v4.0.0/css/line.css"
    />
    <title>Regisration Form</title>
  </head>
  <body>
    <div class="container">
      <header>WELCOME TO SPOT ROUND<center></header>
      <form action="#" class="form" method="post">
        <div class="form first">
          <div class="details personal">
            <span class="title">STUDENT REGISTRATION FORM </span>
            <div class="fields">
             <div class="input-field">
                <label>Full Name (as per 10th/12th marksheet)</label
                ><input type="text" name="res_full_name" placeholder="Enter your name" required />
               </div>
              <div class="input-field">
                <label>Application Id</label
                ><input
                type="text" name="res_app_id"
                  placeholder="Enter your application Id "
                  required
                />
              </div>
              <div class="input-field">
                <label>Date of Birth</label
                ><input type="date" name="res_dob" placeholder="Enter birth date" required />
              </div>
              <div class="input-field">
                <label>State level Merit Number</label
                ><input
                  type="number"
                  name="res_merit_no"
                  placeholder="Enter your merit number"
                  required
                />
              </div>
              <div class="input-field">
                <label>Mobile Number</label
                ><input
                  type="number" name="res_mobile_no"
                  placeholder="Enter mobile number" 
                  required
                />
              </div>
              <div class="input-field">
                <label>Home District</label
                >
                <select name="res_home_dis" required>
                  <option disabled selected>Select District</option>
                  <option>Akola</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="input-field">
                <label>Gender</label
                ><select name="res_gender" required>
                  <option disabled selected>Select gender</option>
                  <option>Male</option>
                  <option>Female</option>
                </select>
              </div>
              <div class="input-field">
                <label>Caste</label
                ><select name="res_caste" required>
                  <option disabled selected>Select cast</option>
                  <option>OPEN</option>
                  <option>OBC</option>
                  <option>ST</option>
                  <option>SC</option>
                 <option>NT-A(VJ)</option>
                  <option>NT-B(NT1)</option>
                  <option>NT-C(NT2)</option>
                   <option>NT-D(NT3)</option>
                    <option>SEBC</option>
                </select>
              </div>
              <div class="input-field">
                <label>Did you passed HSC</label
                ><select name="res_pass_hsc" required>
                  <option>Yes</option>
                  <option>No</option>
                </select>
              </div>
              <div class="input-field">
                <label>HSC stream (if applicable)</label
                ><select name="res_hsc_stream">
                  <option disabled selected>Select stream</option>
                  <option>Home Science</option>
                  <option>Arts</option>
                  <option>Science</option>
                  <option>Commerce</option>
                </select>
              </div>
              <div class="input-field">
                <label>Intermidate Grade - Drawing Exam</label
                ><select name="res_intermidate" required >
                  <option disabled selected>Drawing Exam</option>
                  <option>Yes</option>
                  <option>No</option>
                </select>
              </div>
              <div class="input-field">
                <label>ITI Exam (if applicable)</label
                ><select name="res_iti" required>
                  <option>Yes</option>
                  <option>No</option>
                </select>
              </div>
            </div>
          </div>
          <!-- <hr class="hr_row" /> -->
          <div class="details ID">
            <span class="title">SSC Marks</span>
            <div class="fields">
              <div class="input-field">

                <label>English </label
                ><input
                  type="number"
                  name="res_eng_mark"
                  placeholder="Enter English marks"
                  
                />
              </div>
              <div class="input-field">
                <label>Math </label
                ><input
                  type="number"
                  name="res_math_mark"
                  placeholder="Enter Maths marks"
                  
                />
              </div>
              <div class="input-field">
                <label>Science </label
                ><input
                  type="number"
                  name="res_science_mark"

                  placeholder="Enter Science marks"
                  
                />
              </div>
              <div class="input-field">
                <label>Technical / Non Technical </label
                ><select name="res_tech_non_tech">
                  <option>YES</option>
                  <option>NO</option>
                 </select>
                
              </div>
              <div class="input-field">
                <label>Total Marks</label
                ><input
                  type="number"
                 name="res_ssc_total_mark"
                  placeholder="Enter total makrs"
                />
              </div>
              <div class="input-field">
                <label>Percentage (%)</label
                ><input
                  type="text"
                  name="res_ssc_percent"
                  placeholder="Enter your percentage"
                  
                />
              </div>
            </div>
          </div>
          <!-- <hr class="hr_row" /> -->

          <div class="details ID">
            <span class="title">HSC Marks</span>
            <div class="fields">
              <div class="input-field">
                <label>English </label
                ><input
                  type="number"
                  name="res_hsc_eng"

                  placeholder="Enter English marks"
                  
                />
              </div>
              <div class="input-field">
                <label>Math </label
                ><input
                  type="number"
                  name="res_hsc_math"
                  placeholder="Enter Maths marks"
                  
                 
                />
              </div>
              <div class="input-field">
                <label>Science </label
                ><input
                  type="number"
                  name="res_hsc_science"
                  placeholder="Enter Science marks"
                  
                />
              </div>
              <div class="input-field">
                <label>Technical / Non Technical </label
                ><select name="res_tech_non_tech_hsc">
                  <option>YES</option>
                  <option>NO</option>
                 </select>
              </div>
              <div class="input-field">
                <label>Total Marks</label
                ><input
                  type="number"
                  name="res_hsc_total_mark"
                  placeholder="Enter total makrs"
                  
                />
              </div>
              <div class="input-field">
                <label>Percentage (%)</label
                ><input
                  type="text"
                  name="res_hsc_percent"
                  placeholder="Enter your percentage"
                  
                />
              </div>
                <div class="input-field">
                <label>Physical Handicap / Special type</label
                ><select name="res_special_type" required>
                  <option disabled selected>Select spatial type of category</option>
                  <option>Orphan</option>
                  <option>WPD</option>
                </select>

                 </div>
                <div class="input-field">
                <label>Institite Application ID</label
                ><input
                  type="text"
                  name="res_inst_appid"
                  placeholder="Enter your inst app id"
                
                />

                </select>
                     </div>
             <button name="sut">SUBMIT</button>
           </div>
 
             
                </form>
    </div>
  </body>
</html>
<?php
include('connection.php');
if(isset($_POST['sut']))
{
$full_name=$_POST["res_full_name"];

//NOT COMPULSORY
if(empty($_POST["res_app_id"])){
           $app_id="---";
        }
else{
          $app_id=$_POST["res_app_id"];
      }

$dob=$_POST["res_dob"];
$merit_list=$_POST["res_merit_no"];
$mobile=$_POST["res_mobile_no"];
$gender=$_POST["res_gender"];
$caste=$_POST["res_caste"];
$hsc_status=$_POST["res_pass_hsc"];
$intermidate_status=$_POST["res_intermidate"];
$iti_status=$_POST["res_iti"];
$ssc_eng=$_POST["res_eng_mark"];
$ssc_math=$_POST["res_math_mark"];
$ssc_science=$_POST["res_science_mark"];
$tech_ssc=$_POST["res_tech_non_tech"];
$total_mrk=$_POST["res_ssc_total_mark"];
$ssc_percent=$_POST["res_ssc_percent"];
$home_district=$_POST["res_home_dis"];
$inst_appid=$_POST["res_inst_appid"];
$specialtype=$_POST["res_special_type"];
//NOT COMPULSORY
if(empty($_POST["res_hsc_stream"])){
           $hsc_stream="---";
        }
else{
          $hsc_stream=$_POST["res_hsc_stream"];
        }

//NOT COMPULSORY
if(empty($_POST["res_hsc_eng"])){
           $hsc_eng="---";
        }
        else{
          $hsc_eng=$_POST["res_hsc_eng"];
        }
if(empty($_POST["res_hsc_math"])){
           $hsc_math="---";
        }
        else{
          $hsc_math=$_POST["res_hsc_math"];
        }
if(empty($_POST["res_hsc_science"])){
           $hsc_science="---";
        }
        else{
          $hsc_science=$_POST["res_hsc_science"];
        }

if(empty($_POST["res_hsc_tech_non"])){
           $tech_hsc="---";
        }
        else{
          $tech_hsc=$_POST["res_hsc_tech_non"];
        }
if(empty($_POST["res_hsc_total_mark"])){
          $hsc_total_mrk="---";
        }
        else{
          $hsc_total_mrk=$_POST["res_hsc_total_mark"];
        }
if(empty($_POST["res_hsc_percent"])){
          $hsc_percent="---";
        }
        else{
          $hsc_percent=$_POST["res_hsc_percent"];
        }

// Seat Type Extraction
// Check connection
$f1;
$f2;
$f3;
$f4;
$f;
$cast=$caste;
$ge=$gender;
$type=$tech_ssc;
echo $type;
$dist=$home_district;
if ($cast=="OBC"||$cast=="SC"||$cast=="ST"||$cast=="OPEN"||$cast=="NT-A(VJ)"||$cast=="NT-B(NT1)"||$cast=="NT-C(NT2)"||$cast=="NT-D(NT3)"||$cast=="SEBC")
{
$f3=$cast;
//echo $f3;
}
if ($ge=="Male")
$f2="G";
else
$f2="L";
//echo $f2;
if ($type=="YES")
$f1="T";
else
$f1="N";
//echo $f1;
if ($dist=="Akola")
$f4="H";
else
$f4="O";
//echo $f4;

$f=$f1.$f2.$f3.$f4;
echo $f;
//
$seat_type=$f;
$sql="INSERT INTO stud_reg_temp(`app_id`, `full_name`, `dob`, `merit_list`, `mobile`, `gender`, `caste`, `hsc_status`, `hsc_stream`, `intermidate_status`, `iti_status`, `ssc_eng`, `ssc_math`, `ssc_science`, `tech_ssc`, `total_mrk`, `ssc_percent`, `hsc_eng`, `hsc_math`, `hsc_science`, `tech_hsc`, `hsc_total_mrk`, `hsc_percent`,`home_district`,`seat_type`,`inst_appid`,`specialtype`) VALUES ('$app_id','$full_name','$dob','$merit_list','$mobile','$gender','$caste','$hsc_status','$hsc_stream','$intermidate_status','$iti_status','$ssc_eng','$ssc_math','$ssc_science','$tech_ssc','$total_mrk','$ssc_percent','$hsc_eng','$hsc_math','$hsc_science','$tech_hsc','$hsc_total_mrk','$hsc_percent','$home_district','$seat_type','$inst_appid','$specialtype')";

//echo("<H3>SUCCESSFULL FILLED FORM</H3>");

  if($conn->query($sql) === TRUE) {
 echo("<h2><b>FORM FILLED SUCCESSFULLLY!</b></h2>");
 echo("<h3>WAIT FOR THE VERIFICATION!</h3><br>");
   
} else {
  echo "Fill form Again";
}

}
?>