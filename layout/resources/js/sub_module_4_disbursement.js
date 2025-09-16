// disbursement.js

function showModal() {
    const modal = document.getElementById('confirmation-modal');
    modal.style.display = 'flex';
}

function hideModal() {
    const modal = document.getElementById('confirmation-modal');
    modal.style.display = 'none';
}

function approveDisbursement() {
    // This is where you would add logic to handle the approval.
    // For example, you would make an API call here.
    alert('Disbursement approved!');
    hideModal();
}