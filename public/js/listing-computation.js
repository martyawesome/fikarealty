document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.calc-input');

    function formatCurrency(amount) {
        return 'P' + parseFloat(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        // Fetch values from inputs
        const totalPrice = parseFloat(document.getElementById('total_price').value) || 0;
        const reservationFee = parseFloat(document.getElementById('reservation_fee').value) || 0;
        const dpPercent = (parseFloat(document.getElementById('dp_percent').value) || 0) / 100;
        const dpMonths = parseInt(document.getElementById('dp_months').value) || 1;
        const loanYears = parseInt(document.getElementById('loan_years').value) || 1;
        const annualInterestRate = (parseFloat(document.getElementById('interest_rate').value) || 0) / 100;

        // 1. Calculations
        const totalDownpayment = totalPrice * dpPercent;
        const netDownpayment = Math.max(totalDownpayment - reservationFee, 0);
        const monthlyDownpayment = dpMonths > 0 ? (netDownpayment / dpMonths) : 0;

        const loanAmount = Math.max(totalPrice - totalDownpayment, 0);

        const monthlyInterestRate = annualInterestRate / 12;
        const totalLoanMonths = loanYears * 12;
        let monthlyAmortization = 0;

        if (loanAmount > 0 && totalLoanMonths > 0) {
            if (monthlyInterestRate > 0) {
                monthlyAmortization = (loanAmount * monthlyInterestRate * Math.pow(1 + monthlyInterestRate, totalLoanMonths))
                    / (Math.pow(1 + monthlyInterestRate, totalLoanMonths) - 1);
            } else {
                monthlyAmortization = loanAmount / totalLoanMonths;
            }
        }

        // 2. Update the DOM
        document.getElementById('res_reservation_fee').innerText = formatCurrency(reservationFee);
        document.getElementById('res_dp_label').innerText = `Net Downpayment (${dpMonths} mos):`;
        document.getElementById('res_net_dp').innerText = formatCurrency(netDownpayment);
        document.getElementById('res_monthly_dp').innerText = formatCurrency(monthlyDownpayment) + ' / mo';
        document.getElementById('res_loan_amount').innerText = formatCurrency(loanAmount);
        document.getElementById('res_loan_label').innerHTML = `<strong>Monthly Amortization (${loanYears} yrs):</strong>`;
        document.getElementById('res_monthly_amortization').innerText = formatCurrency(monthlyAmortization) + ' / mo';
    }

    // Attach event listeners to all calculator inputs
    inputs.forEach(input => {
        input.addEventListener('input', calculate);
    });
});