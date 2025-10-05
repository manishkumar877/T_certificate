<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

if (isset($_POST['name'])) {
    $name = strtoupper($_POST['name']); // Name in uppercase

    // Convert your logo.png into base64
    $logoPath = __DIR__ . "/logo.png"; // put logo.png in same folder as this script
    $logoHtml = "";
    if (file_exists($logoPath)) {
        $logoData = base64_encode(file_get_contents($logoPath));
        $logoHtml = '<img src="data:image/png;base64,' . $logoData . '" alt="Logo" style="width:350px;height:auto;">';
    }

    // Full certificate HTML
    $html = '
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8" />
      <title>Certificate</title>
      <style>
        body {
          margin: 0;
          padding: 0;
          font-family: "Times New Roman", serif;
          background: #ffffff;
        }
        .certificate {
          border: 8px solid #d4af37;
          padding: 40px;
          text-align: center;
          position: relative;
          width: 90%;
          height: 80%;
          margin: auto;
        }
        .cert-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 20px;
        }
        .cert-title {
          font-size: 48px;
          font-weight: bold;
        }
        .cert-subtitle {
          font-size: 22px;
          margin-top: -10px;
          font-weight: 600;
        }
        .presented {
          font-size: 18px;
          color: #b8860b;
          margin-top: 15px;
        }
        .recipient {
          font-size: 42px;
          font-weight: bold;
          margin: 15px 0;
            color: #729cd3ff;
        }
        .desc {
          font-size: 16px;
          margin: 20px auto;
          max-width: 600px;
          color: #555;
        }
       
        .sign-box {
          text-align: center;
          width: 40%;
        }
        .sign-line {
          border-top: 1px solid #000;
          width: 70%;
          margin: 0 auto 8px;
        }
          .sign-row {
  display: flex;
  justify-content: space-between;
  margin-top: 120px;
  font-weight: bold;
  font-size: 18px;
}
.hod {
margin-left: 50px;
  text-align: left;
}
.principal {
  text-align: right;
}

      </style>
    </head>
    <body>
      <div class="certificate">
        <div class="cert-header">
          <div>' . $logoHtml . '</div><br><br>
          <div>
            <div class="cert-title">CERTIFICATE OF APPRECIATION</div>
            
          </div>
          <div></div>
        </div>

        <div class="presented">THIS CERTIFICATE IS PRESENTED TO :</div>
        <div class="recipient">' . $name . '</div>
    <div class="cert-subtitle">Poster Making Competition</div>
   
    
        
        <p class="desc">Hopefully, this achievement will be the first step towards bigger success.<br>
        Keep trying and give your best.</p>
        
        <div class="sign-row">
  <div class="hod">Pradeep Kumar (HOD)</div>
  <div class="principal"> Kamini Rajput(Principal)</div>
</div>
      </div>
    </body>
    </html>
    ';

    // Create PDF
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("certificate.pdf", ["Attachment" => 1]);
}
?>
