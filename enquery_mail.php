<?php
$body = '';

require_once("class.phpmailer.php");

// 	$usermail = "sales@ramadaencorekathmandu.com";
$usermail = "shakyanitish55@gmail.com";	
$sitename = "Ramada By Wyndham Itahari";
$ccusermail = "";

if ($_POST['action'] == "forContact") {

	foreach ($_POST as $key => $val) {
		$$key = $val;
	}
	$body = '
	<table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
	  <tr>
		<td><p>Dear Sir,</p>
		</td>
	  </tr>
	  <tr>
		<td><p><span style="color:#0065B3; font-size:14px; font-weight:bold">Contact message</span><br />
		  The details provided are:</p>
		  <p><strong>Fullname</strong> : ' . $form_name . '<br />		
		  <strong>E-mail Address</strong>: ' . $form_email . '<br />
          <strong>Phone Number</strong>: ' . $form_phone . '<br />
		  <strong>Address</strong>: ' . $form_address . '<br />
		  <strong>Message</strong>: ' . $form_message . '<br />
		  </p>
		</td>
	  </tr>
	  <tr>
		<td><p>&nbsp;</p>
		<p>Thank you,<br />
		' . $form_name . '
		</p></td>
	  </tr>
	</table>
	';

	/*
	* mail info
	*/

	$mail = new PHPMailer(); // defaults to using php "mail()"

	$mail->SetFrom($form_email, $form_name);
	$mail->AddReplyTo($form_email, $form_name);

	$mail->AddAddress($usermail, $sitename);
	// if add extra email address on back end
	if (!empty($ccusermail)) {
		$rec = explode(';', $ccusermail);
		if ($rec) {
			foreach ($rec as $row) {
				$mail->AddCC($row, $sitename);
			}
		}
	}

	$mail->Subject    = 'Enquiry mail from ' . $form_name;

	$mail->MsgHTML($body);

	if (!$mail->Send()) {
		echo json_encode(array("action" => "unsuccess", "message" => "We could not sent your message at the time. Please try again later."));
	} else {
		echo json_encode(array("action" => "success", "message" => "Message received. We'll get back to you soon."));
	}
} elseif ($_POST['action'] == "forService") {

	foreach ($_POST as $key => $val) {
		$$key = $val;
	}

	$body = '

	<table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
	  <tr>
		<td><p>Dear Sir,</p>
		</td>
	  </tr>
	  <tr>

      
		<td><p><span style="color:#0065B3; font-size:14px; font-weight:bold">Offer enquiry</span><br />
		  The details provided are:  
		</p>
		
		  <p>
		  <strong>Offer Title</strong> : ' . $service_title . '<br /> 

		  <strong>Fullname</strong> : ' . $form_name . '<br />		
		  <strong>E-mail Address</strong>: ' . $form_email . '<br />
          <strong>Phone Number</strong>: ' . $form_phone . '<br />
		  <strong>Message</strong>: ' . $form_message . '<br />
		  </p>
		</td>
	  </tr>
	  <tr>
		<td><p>&nbsp;</p>
		<p>Thank you,<br />
		' . $form_name . '
		</p></td>
	  </tr>
	</table>
	';


	/*
	* mail info
	*/

	$mail = new PHPMailer(); // defaults to using php "mail()"


//Smtp Credential here
	// $mail->isSMTP();                             // Tell PHPMailer to use SMTP
	// $mail->Host       = 'smtp.example.com';      // Your SMTP server (e.g., smtp.gmail.com)
	// $mail->SMTPAuth   = true;                    // Enable SMTP authentication
	// $mail->Username   = 'shakyanitish55@gmail.com'; // Your full email address
	// $mail->Password   = 'favbxilwkgzbjscw';     // Your email password (or App Password)
	// $mail->SMTPSecure = '465';                   // Encryption (tls or ssl)
	// $mail->Port       = 587;
//end here


	$mail->SetFrom($form_email, $form_name);
	$mail->AddReplyTo($form_email, $form_name);

	$mail->AddAddress($usermail, $sitename);
	// if add extra email address on back end
	if (!empty($ccusermail)) {
		$rec = explode(';', $ccusermail);
		if ($rec) {
			foreach ($rec as $row) {
				$mail->AddCC($row, $sitename);
			}
		}
	}

	$mail->Subject    = 'Offer enquiry mail from ' . $form_name;

	$mail->MsgHTML($body);

	if (!$mail->Send()) {
		echo json_encode(array("action" => "unsuccess", "message" => "We could not sent your message at the time. Please try again later."));
	} else {
		echo json_encode(array("action" => "success", "message" => "Your inquiry has been submitted successfully."));
	}
} elseif ($_POST['action'] == "forHall") {


	// $hall_title = $_POST['hall_title'] ?? '';

	// $hall_title = isset($_POST['hall_title']) ? $_POST['hall_title'] : '';
	foreach ($_POST as $key => $val) {
		$$key = $val;
	}

	$body = '
	<table width="100%" border="0" cellpadding="0" style="font:12px Arial, serif;color:#222;">
	  <tr>
		<td><p>Dear Sir,</p>
		</td>
	  </tr>
	  <tr>
		<td><p><span style="color:#0065B3; font-size:14px; font-weight:bold">Hall enquiry message</span><br />
		  The details provided are: </p>
		  <p>
		 <strong>Hall</strong> : ' . $hall_title . '<br /> 
		  <strong>Fullname</strong> : ' . $form_name . '<br />		
		  <strong>E-mail Address</strong>: ' . $form_email . '<br />
          <strong>Phone Number</strong>: ' . $form_phone . '<br />
		  <strong>Address</strong>: ' . $form_address . '<br />


		  <strong>Event Name</strong>: ' . $form_eventname . '<br />
          <strong>Schedule Slot</strong>: ' . $schedule . '<br />
		  <strong>Date</strong>: ' . $form_eventDate . '<br />
		  <strong>Pax</strong>: ' . $form_pax . '<br />
		  <strong>Message</strong>: ' . $form_message . '<br />

		  </p>
		</td>
	  </tr>
	  <tr>
		<td><p>&nbsp;</p>
		<p>Thank you,<br />
		' . $form_name . '
		</p></td>
	  </tr>
	</table>
	';

	/*
	* mail info
	*/

	$mail = new PHPMailer(); // defaults to using php "mail()"

	$mail->SetFrom($form_email, $form_name);
	$mail->AddReplyTo($form_email, $form_name);

	$mail->AddAddress($usermail, $sitename);
	// if add extra email address on back end
	if (!empty($ccusermail)) {
		$rec = explode(';', $ccusermail);
		if ($rec) {
			foreach ($rec as $row) {
				$mail->AddCC($row, $sitename);
			}
		}
	}

	$mail->Subject    = 'Hall enquiry mail from ' . $form_name;

	$mail->MsgHTML($body);

	if (!$mail->Send()) {
		echo json_encode(array("action" => "unsuccess", "message" => "We could not sent your message at the time. Please try again later."));
	} else {
		echo json_encode(array("action" => "success", "message" => "Thank you! Our events team will reach out soon."));
	}
}
