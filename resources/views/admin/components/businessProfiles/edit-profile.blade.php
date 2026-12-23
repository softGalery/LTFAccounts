<!-- Modal -->
<div class="modal fade" id="editProfile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Business Profile</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body col">
          <form id="accounts-payable-form">
            <div class="mb-6">
                <label for="accountsPayableName" class="form-label">Accounts Payable Name</label>
                <input type="text" class="form-control" id="accountsPayableName" aria-describedby="accountsPayableName">
            </div>  
            <div class="mb-6">
                <label for="accountsPayableInvoiceNumber" class="form-label">Accounts Payable Invoice Number</label>
                <input type="number" class="form-control" id="accountsPayableInvoiceNumber" aria-describedby="accountsPayableInvoiceNumber">
            </div>
            <div class="mb-6">
                <label for="billDate" class="form-label">Bill Date</label>
                <input type="date" class="form-control" id="billDate" aria-describedby="billDate">
            </div>
            <div class="mb-6">
                <label for="dueDate" class="form-label">Due Date</label>
                <input type="date" class="form-control" id="dueDate" aria-describedby="dueDate">
            </div>
            <div class="mb-6">
                <label for="description" class="form-label">Accounts Payable Details</label>
                <input type="text" class="form-control" id="description" aria-describedby="description">
            </div>
            <div class="mb-6">
                <label for="totalAmount" class="form-label">Total Amount</label>
                <input type="number" class="form-control" id="totalAmount" aria-describedby="totalAmount">
            </div>
            <div class="mb-6">
                <label for="paidAmount" class="form-label">Paid Amount</label>
                <input type="number" class="form-control" id="paidAmount" aria-describedby="paidAmount">
            </div>
            <div class="mb-6">
                <label for="status" class="form-label">Accounts Payable Status</label>
                <input type="number" class="form-control" id="status" aria-describedby="status">
            </div>
            <div class="mb-6">
                <label for="note" class="form-label">Accounts Payable Note</label>
                <input type="text" class="form-control" id="acpNote" aria-describedby="note">
            </div>
          </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="acpClose" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" onclick="createAccountsPayable()" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
<script>
  
</script>
