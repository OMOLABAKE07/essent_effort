<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @page {
            header: page-header;
            footer: page-footer;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right !important;
        }

        .paragraph {
            text-indent: 50px;
        }

        .row {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            /* margin-right: -14px;
            margin-left: -14px; */
        }

        .col-12 {
            -ms-flex: 0 0 100%;
            flex: 0 0 100%;
            width: 100%;
        }

        .col-6 {
            -ms-flex: 0 0 50%;
            flex: 0 0 50%;
            width: 50%;
        }

        .mb-4 {
            margin-bottom: 2rem;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border-style: ridge;
            border: 1px;
        }
		.flex-container {
        display: flex;
        width: 100% !important;
        font-size: 13px;
        position: relative;
      }

      .half-width {
        width: 50% !important;
      }

      .image-width {
        width: 17% !important;
        height: 120px;
      }

      .image-widths {
        width: 16% !important;
        border: 1px solid black !important;
        height: 120px;
      }

      .bold {
        font-weight: bold;
      }

      .header-font {
        font-size: 25px;
        font-weight: bold;
      }

      .text-center {
        text-align: center;
        justify-content: center;
      }

      .m {
        margin: 20px;
      }

      #table-id {
        border-collapse: collapse;
        width: 100%;
      }

      #table-id td,
      #table-id th {
        border: 1px solid #ddd;
        padding: 3px;
      }

      table {
        width: 100%;
      }

      .text-left {
        text-align: left !important;
      }

      .bordered {
        width: 20% !important;
      }

      .head-container {
        font-size: 13px !important;
        padding: 0px !important;
        justify-content: center !important;
        text-align: center !important;
        width: 50% !important;
      }

      .margin-bottom {
        margin-bottom: 10px;
      }

      .line {
        height: 5px !important;
        color: white !important;
      }

      .text-center {
        text-align: center !important;
      }

      .h2 {
        font-size: 22px !important;
      }

      .h1 {
        font-size: 30px !important;
      }

      .applicant_name {
        border-bottom: solid 3px black;
        text-align: center;
        margin: 0 30px 0 30px;
        text-transform: uppercase !important;
      }

      .applicant_school {
        border-bottom: solid 3px black;
        text-align: center;
        margin: 0 30px 0 30px;
        text-transform: uppercase !important;
        padding-top: 20px;
        padding-right: 30px !important;
      }

      .year {
        border-bottom: dotted 2px black;
        text-align: center;
        padding: 020px 0 20px;
      }

      .mt-3 {
        margin-top: 30px !important;
      }

      .mt-2 {
        margin-top: 20px !important;
      }

      .width {
        width: 80% !important;
      }

      .small-width {
        width: 5% !important;
      }

      .small-font {
        font-size: 14px !important;
        text-align: center;
      }
      .p-text {
        font-size: 1rem !important;
        font-weight: 300 !important;
        line-height: 1.4;
        letter-spacing: 1px !important;
      }
      .text-danger {
        color: rgb(255, 42, 0) !important;
      }
      .border-div {
        border-top: 2px solid #a4174d !important;
        padding: 30px !important;
		margin-right: 25px;
		margin-left: 25px;
      }
      .flex-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* padding: 20px; */
        flex-wrap: wrap;
      }

      .left-text,
      .right-text {
        font-size: 1.3rem;
      }

	  .text-right {
        float: right;
		width: 50%; /* or adjust as necessary */
		text-align: right;
		font-size: 1.3rem;
      }

      @media (max-width: 768px) {
        .flex-container {
          display: flex;
          justify-content: space-between;
          /* padding: 10px; */
          flex-wrap: wrap;
        }
      }
      .signature {
        -ms-flex: 0 0 100% !important;
        flex: 0 0 100% !important;
        width: 100% !important;
        float: right !important;
      }
    </style>
</head>

<body>

    <htmlpageheader name="page-header">
        <br /><br />
        <div class="text-center">
            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt="" style="height:100px; width:100px;">
        </div>
    </htmlpageheader>
    <br /><br /><br /><br />
    <h1></h1>
	<div class="container">
        <div class="row">
          <h3 class="text-center header-font h1" style="padding-top: 13px; margin: 0; color:#002f00;">
			<b>
			TEACHING SERVICE COMMISSION

			</b>
          </h3>
          <p class="text-center" style="padding-top: 1px;padding-bottom: 5px; margin: 0; color:#a4174d;">
           <b>P.M.B 2081, ABEOKUTA, OGUN STATE OF NIGERIA</b>
          </p>
        </div>
        <div class="border-div">
          <div>
            <span class="left-text">TSC. 1039/VOL.VIII</span>
            <p class="text-right" style="margin-right: auto; margin-top:-20px;">September, 2024</p>
          </div>
          <br />
          <br />
          <br />

          <div class="flex-container">
            <div>
              <span
                class="left-text"
                style="font-size: 0.9rem;"
                >
				<b>
				Mr. Bankole Monsuru Olatunji
				</b>
				</span
              >
              <br />
              <span
                class="left-text"
                style="font-size: 0.9rem; font-weight: 300"
                >Magboro Community High School,</span
              >
            </div>
          </div>
          <br />
          <br />

          <div>
            <h3 class="text-center">POSTING OF TEACHERS</h3>

            <p class="p-text" style="text-indent: 50px;">
              I am directed to inform you that the Teaching Service Commission
              has approved your redeployment from
              <strong> Magboro Community Grammar School, Akeran to </strong>
              <strong> Orile-Imole Community High School, Orile-Imo </strong>
              with immediate effect.
            </p>
            <p class="p-text">
              2. <span style="text-indent: 50px;">
			  Kindly ensure strict compliance and properly hand over all
              school materials in your possession to the Principal immediately.
			  </span>
            </p>
            <p class="p-text" >
              3. <span style="text-indent: 50px;">
			  You are required to forward a copy of your assumption of duty
              and posting letter to the Commission through the Zonal Secretary
              no later than two (2) weeks after assuming duty.
			  </span>
            </p>
            <p class="p-text">4. Thank you.</p>
          </div>
          <div class="signature" style="justify-content: end !important">
            <table style="width: 100%" width="100%">
              <tr>
                <td width="80%"></td>
                <td width="20%" style="text-align: center">
                  <div
                    style="
                      display: inline-block;
                      text-align: center;
                      position: relative;
                    "
                  >
                    <div style="position: absolute; right: -200px">
                      <div style="position: relative">
                        <div style="width: 400px">
                          <img
                            src="{{asset('assets/web_assets/img/tsc_signature.png')}}"
                            class="image-fluid"
                            width="100%"
                            style="display: block; margin: 0 auto"
                          />
                        </div>
                        <span
                          class="font-weight-bold"
                          style="position: absolute; bottom: 30px; right: 120px"
                        >
                          Afolabi Abiodun F.(Mrs)
                          <br />
                          <em>for Permanent Secretary,</em>
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    <htmlpagefooter name="page-footer">

    </htmlpagefooter>

</body>

</html>
