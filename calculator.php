<?php include('includes/header.php'); ?>

<section class="calculator-hero">

    <div class="container text-center">

        <h1 class="display-4 fw-bold">
            Financial Calculators
        </h1>

        <p class="lead">
            Plan smarter with our easy-to-use financial tools.
        </p>

    </div>

</section>

<div class="container py-5">

    <div class="row">

        <!-- EMI Calculator -->

        <div class="col-lg-4 mb-4">

            <div class="calculator-card">

                <h3>EMI Calculator</h3>

                <input type="number"
                       id="loanAmount"
                       class="form-control mb-3"
                       placeholder="Loan Amount">

                <input type="number"
                       id="interestRate"
                       class="form-control mb-3"
                       placeholder="Interest Rate (%)">

                <input type="number"
                       id="loanYears"
                       class="form-control mb-3"
                       placeholder="Loan Tenure (Years)">

                <button class="btn btn-primary w-100"
                        onclick="calculateEMI()">

                    Calculate EMI

                </button>

                <div id="emiResult"
                     class="result-box mt-3">
                </div>

            </div>

        </div>

        <!-- SIP Calculator -->

        <div class="col-lg-4 mb-4">

            <div class="calculator-card">

                <h3>SIP Calculator</h3>

                <input type="number"
                       id="sipAmount"
                       class="form-control mb-3"
                       placeholder="Monthly Investment">

                <input type="number"
                       id="sipRate"
                       class="form-control mb-3"
                       placeholder="Expected Return (%)">

                <input type="number"
                       id="sipYears"
                       class="form-control mb-3"
                       placeholder="Investment Period">

                <button class="btn btn-success w-100"
                        onclick="calculateSIP()">

                    Calculate Returns

                </button>

                <div id="sipResult"
                     class="result-box mt-3">
                </div>

            </div>

        </div>

        <!-- Loan Eligibility -->

        <div class="col-lg-4 mb-4">

            <div class="calculator-card">

                <h3>Loan Eligibility</h3>

                <input type="number"
                       id="monthlyIncome"
                       class="form-control mb-3"
                       placeholder="Monthly Income">

                <input type="number"
                       id="existingEMI"
                       class="form-control mb-3"
                       placeholder="Existing EMI">

                <input type="number"
                       id="eligibilityYears"
                       class="form-control mb-3"
                       placeholder="Loan Tenure">

                <button class="btn btn-warning w-100"
                        onclick="calculateEligibility()">

                    Check Eligibility

                </button>

                <div id="eligibilityResult"
                     class="result-box mt-3">
                </div>

            </div>

        </div>

    </div>

</div>

<script>

function calculateEMI(){

let P =
parseFloat(document.getElementById("loanAmount").value);

let R =
parseFloat(document.getElementById("interestRate").value)/12/100;

let N =
parseFloat(document.getElementById("loanYears").value)*12;

let EMI =
(P*R*Math.pow(1+R,N))/
(Math.pow(1+R,N)-1);

document.getElementById("emiResult").innerHTML=
"<h5>Monthly EMI</h5><h3>₹ "+
EMI.toFixed(2)+"</h3>";
}

function calculateSIP(){

let P =
parseFloat(document.getElementById("sipAmount").value);

let R =
parseFloat(document.getElementById("sipRate").value)/12/100;

let N =
parseFloat(document.getElementById("sipYears").value)*12;

let FV =
P*((Math.pow(1+R,N)-1)/R)*(1+R);

document.getElementById("sipResult").innerHTML=
"<h5>Future Value</h5><h3>₹ "+
FV.toFixed(2)+"</h3>";
}

function calculateEligibility(){

let income =
parseFloat(document.getElementById("monthlyIncome").value);

let emi =
parseFloat(document.getElementById("existingEMI").value);

let years =
parseFloat(document.getElementById("eligibilityYears").value);

let eligible =
((income*0.6)-emi)*years*12;

document.getElementById("eligibilityResult").innerHTML=
"<h5>Estimated Eligibility</h5><h3>₹ "+
eligible.toFixed(0)+"</h3>";
}

</script>

<?php include('includes/footer.php'); ?>