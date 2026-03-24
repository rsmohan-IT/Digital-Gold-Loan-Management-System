document.addEventListener('DOMContentLoaded', function() {
    // Toggle Sidebar for mobile
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if(toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // Initialize Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Auto Calculations For Loan Form
    const grossWeightInput = document.getElementById('gross_weight');
    const stoneWeightInput = document.getElementById('stone_weight');
    const netWeightInput = document.getElementById('net_weight');
    const goldRateInput = document.getElementById('gold_rate');
    const eligibleAmountInput = document.getElementById('eligible_amount');
    const loanAmountInput = document.getElementById('loan_amount');

    function calculateNetWeight() {
        if(grossWeightInput && stoneWeightInput && netWeightInput) {
            let gross = parseFloat(grossWeightInput.value) || 0;
            let stone = parseFloat(stoneWeightInput.value) || 0;
            let net = gross - stone;
            netWeightInput.value = net.toFixed(3);
            calculateEligibility();
        }
    }

    function calculateEligibility() {
        if(netWeightInput && goldRateInput && eligibleAmountInput) {
            let net = parseFloat(netWeightInput.value) || 0;
            let rate = parseFloat(goldRateInput.value) || 0;
            // Common formula: (Rate * Net Weight) * Market Value Percent (e.g. 75%)
            let ltv = 0.75; // Loan to Value ratio
            let eligible = net * rate * ltv;
            eligibleAmountInput.value = eligible.toFixed(2);
        }
    }

    if(grossWeightInput) grossWeightInput.addEventListener('input', calculateNetWeight);
    if(stoneWeightInput) stoneWeightInput.addEventListener('input', calculateNetWeight);
    if(goldRateInput) goldRateInput.addEventListener('input', calculateEligibility);

});

// AJAX Customer Search for Loan Form
function searchCustomer(query) {
    if(query.length > 2) {
        fetch(`includes/ajax_search_customer.php?q=${query}`)
            .then(response => response.json())
            .then(data => {
                let resultsDiv = document.getElementById('customer_results');
                resultsDiv.innerHTML = '';
                data.forEach(customer => {
                    let div = document.createElement('div');
                    div.className = 'list-group-item list-group-item-action';
                    div.innerHTML = `${customer.full_name} (${customer.mobile})`;
                    div.onclick = function() {
                        document.getElementById('customer_id').value = customer.id;
                        document.getElementById('customer_search').value = customer.full_name;
                        resultsDiv.innerHTML = '';
                    };
                    resultsDiv.appendChild(div);
                });
            });
    }
}
