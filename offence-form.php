<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
include_once 'header.php';
?>

<style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            padding: 120px 0 60px;
    background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
        url('images/mission-bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: #fff9c4; /* කහ පාට background */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            border: 3px solid #ffc107; /* කහ පාට border */
        }
        
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 2px solid #ffc107; /* කහ පාට border */
        }
        
        .form-header {
            margin-bottom: 20px;
        }
        
        .form-header p {
            margin-bottom: 10px;
        }
        
        .form-header .driver-info {
            border-bottom: 1px solid #ffc107; /* කහ පාට border */
            padding-bottom: 10px;
        }
        
        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }
        
        .fines-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
            min-width: 700px; /* ensures the table doesn't get too squeezed */
        }
        
        .fines-table th, .fines-table td {
            border: 1px solid #ffc107; /* කහ පාට border */
            padding: 10px;
            text-align: left;
        }
        
        .fines-table th {
            background-color: #ffeb3b; /* තවත් තද කහ පාට */
            font-weight: bold;
        }
        
        .fines-table .fine-amount {
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }
        
        .offence-number {
            font-weight: bold;
            padding-right: 5px;
        }
        
        /* Mobile view styling */
        @media screen and (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .fines-table {
                font-size: 12px;
            }
            
            .fines-table th, .fines-table td {
                padding: 8px 5px;
            }
            
            h1 {
                font-size: 20px;
            }
        }
        
        @media screen and (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .container {
                padding: 8px;
            }
            
            .fines-table {
                font-size: 11px;
            }
            
            .fines-table th, .fines-table td {
                padding: 6px 4px;
            }
            
            h1 {
                font-size: 18px;
                margin-bottom: 15px;
            }
        }
    </style>

    <div class="container">
        <h1>Sri Lanka Traffic Violations And Fines</h1>
        

        
        <div class="table-wrapper">
            <table class="fines-table">
                <thead>
                    <tr>
                        <th>වරද/වැරැද්ද/Offence</th>
                        <th>දණ්ඩ/தண்டத்தொகை/Fine</th>
                        <th>වරද/වැරැද්ද/Offence</th>
                        <th>දණ්ඩ/தண்டத்தொகை/Fine</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="offence-number">1.</span> හැඳුනුම්පත් නොගෙන යාම / அடையாளப்பலகைகள் இல்லாமல் / Identification Plates</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">20.</span> ආරක්ෂිත හිස්වැසුම් නොපැලඳීම / பாதுகாப்பு தலைக்கவசங்கள் அணியாமை / Not wearing protective helmets</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">2.</span> ආදායම් බලපත්‍ර රැගෙන නොයාම / இறைவரி அனுமதிப்பத்திரம் கொண்டு செல்லாமை / Not Carrying R.L.</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">21.</span> ප්‍රචාරක වත් වස් දැක්වීම් නොගැලපෙන / முடிக்கனாடி மற்றும் சாகசத்திலிருந்து விளம்பரங்களை விநியோகித்தல் / Distribution of Advertisements</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">3.</span> ආදායම් බලපත්‍ර නීති උල්ලංඝනය / இறைவரி அனுமதிப்பத்திரக் கட்டுப்பாடுகளை மீறல் / Contravening R.L. provisions</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">22.</span> වාහනයකින් අධික ශබ්දය නිකුත් කිරීම / வாகனத்திலிருந்து மிதமிஞ்சிய ஒலியை ஏற்படுதல்/Excessive use of Noise</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">4.</span> බලපත්‍ර නොමැතිව හදිසි සේවා සහ පොදු සේවා වාහනයක් පැදවීම / அனுமதிப்பத்திரமின்றி அவசரகாலச் சேவை வாகனங்களையும் பொதுச்சேவை வாகனங்களையும் ஓட்டுதல் / Driving Emergency Service Vehicles & Public Service Vehicles without D.L.</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">23.</span> පොලිස් නිලධාරීන්/ගේ නියාමකයින්ගේ විධාන සහ සංඥාවලට අවනත නොවීම / பொலிஸ் அலுவலர்கள் முகவர்யாரின் பணிப்புக்களுக்கும் சைகைகளுக்கும் கீழ்ப் படியத் தவறுதல்/Disobeying Directions & Signals of Police Officers/ Traffic Wardens</td>
                        <td class="fine-amount">Rs. 2000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">5.</span> බලපත්‍රයක් නොමැතිව විශේෂ කාර්ය වාහන පැදවීම / அனுமதிப்பத்திரமின்றி சிறப்பு நோக்க வாகனங்களைச் செலுத்துதல் / Driving Special Purpose Vehicles without a license</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">24.</span> මාර්ග සංඥා නොපිළිපැදීම / விதிகளுக்கு விதிமுறைகளும் பின்பற்றாமை / Non-Compliance with Traffic Signals</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">6.</span> බලපත්‍රයක් නොමැතිව රසායනික ද්‍රව්‍ය, උපද්‍රවකාරී අපද්‍රව්‍ය පූරිත වාහනයක් පැදවීම / ஒரு அனுமதி பெறாமுடன் ஆபத்தான கழிவுகள் நிரப்பப்பட்ட வாகனத்தைச் செலுத்துதல் / Driving a vehicle loaded with chemicals / hazardous waste without a license</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">25.</span> පංච්චියට ඉන්ධන ලබාගැනීමේදී ගත යුතු ආරක්ෂක පියවරයන් / தாங்கியுள் எரிபொருள் நிரப்பப்படாது எடுக்கப்படிய முன்கருதல்களை எடுக்க தவறுதல் / Failure to take precautions when discharging fuel into tank</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">7.</span> පන්තියකට අයත් වාහනයක් පැදවීම සඳහා බලපත්‍රයක් නොමැතිවීම / குறிப்பிட்டவொரு வகுப்பிலுள்ளான வாகனமொன்றைச் செலுத்துவதற்கான அனுமதிப்பத்திரமின்மை / Not having a License to drive a specific class of vehicles</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">26.</span> මෝටර් වාහන නැවැත්වීම හා නතර කිරීම / மோட்டார் வாகனங்களை நிறுத்துதல் மற்றும் தரித்து வைத்தல் / Halting or Parking</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">8.</span> රියදුරු බලපත්‍ර රැගෙන නොයාම / சாரதி அனுமதிப்பத்திரத்தைக் கொண்டு செல்லத் தவறுதல் / Not carrying D.L.</td>
                        <td class="fine-amount">Rs. 1000.00</td>
                        <td><span class="offence-number">27.</span> මෝටර් වාහනයක් නතර කිරීමේදී ගතයුතු පූර්වාරක්ෂක පියවර නොගැනීම / மோட்டார் வாகனத்தை நிறுத்துகையில் எடுக்க வேண்டிய முற்காப்பு நடவாடிக்ளை பின்பற்றாமை / Non-use of precautions when parking</td>
                        <td class="fine-amount">Rs. 2000.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">9.</span> උපදේශක බලපත්‍රයක් නොමැතිවීම / கற்பிப்புதல் அனுமதிப்பத்திரமின்மை / Not having an instructor's license</td>
                        <td class="fine-amount">Rs. 2000.00</td>
                        <td><span class="offence-number">28.</span> මෝටර් වාහනයක හෝ කෙරෝ රථයක වැඩිපුර මගීන් ගෙනයාම / மோட்டார் வாகன்களில் அல்லது கோச்சுக்களில் அதிகளவான ஆட்களை ஏற்றிச் செல்லல்/Excessive carriage of persons in motor car or private coach</td>
                        <td class="fine-amount">Rs. 500.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">10.</span> වේගසීමා පිළිපැදීම උල්ලංඝනය / வேக எல்லை ஏற்பாடுகளுக்கு இணங்கியாழு காமை /Contravening Speed Limits</td>
                        <td class="fine-amount">Rs. 3000.00</td>
                        <td><span class="offence-number">29.</span> ඕම්නිබසල වැඩිපුර මගීන් ගෙනයාම / பொருந்துவனவான பயணிகளை ஏற்றும் செல்லல்/Carriage of passengers in excess in omnibuses</td>
                        <td class="fine-amount">Rs. 500.00</td>
                    </tr>
                    <tr>
                        <td><span class="offence-number">11.</span> මාර්ග නීතිවලට අවනත නොවීම / வீதி விதிகளுக்கு இணங்கியொழுகத் தவறுதல் / Disobeying Road Rules</td>
                        <td class="fine-amount">Rs. 2000.00</td>
                        <td><span class="offence-number">30.</span> ලොරි රථයක හෝ මෝටර් ත්‍රීරෝද රථ් රථයක උපරිම බර ඉක්මවා භාණ්ඩ ගෙනයාම / லொறிகளில் அல்லது மோட்டார் முச்சக்கர வாகனியில் அதிகூடிய அளவில் பொருள்களை ஏற்றிச்செல்லல் / Carriage on lorry or Motor Tricycle van of goods in excess</td>
                        <td class="fine-amount">Rs. 500.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<?php include_once 'footer.php'; ?> 