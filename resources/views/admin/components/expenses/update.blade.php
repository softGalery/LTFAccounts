<div class="modal fade" id="expenseUpdate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog col-12 col-lg-10">
        <div class="modal-content col-12">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Update Expense</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body col-12">
                <form id="expense-update">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col border-end">
                                <div class="mb-5">
                                    <label for="recipient-name" class="col-form-label">Name:</label>
                                    <input type="text" class="form-control" id="expenseNameUpdate">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Description:</label>
                                    <textarea class="form-control" id="expenseDescriptionUpdate"></textarea>
                                </div>
                                <div class="mb-5">
                                    <label for="recipient-name" class="col-form-label">Amount:</label>
                                    <input type="text" class="form-control" id="expenseAmountUpdate">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Voucher:</label>
                                    <img class="w-15" id="updateExpenseImg" src="{{asset('assets/images/default.jpg')}}"/>
                                    <input oninput="updateExpenseImg.src=window.URL.createObjectURL(this.files[0])" type="file" class="form-control addCatName" id="expenseImageUpdate">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Type:</label>
                                    <select class="form-select" id="expenseTypeUpdate">
                                        <option value="">Choose Type</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank</option>
                                        <option value="accounts_payable">Accounts Payable</option>
                                    </select>
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">date:</label>
                                    <input type="date" class="form-control" id="expense-date-update">
                                </div>
                                <div class="mb-5">
                                    <input class="d-none" id="expenseUpdateID">
                                    <input class="d-none" id="expenseImageUpdateFilePath">
                                </div>
                            </div>

                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="expense-update-modal-close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="updateExpense()" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
<script>
async function getExpenseById(id, filePath) {
    document.getElementById('expenseUpdateID').value = id;
    document.getElementById('expenseImageUpdateFilePath').value = filePath;

    document.getElementById('updateExpenseImg').src = filePath;
    let res = await axios.post("/get-expense-by-id", {id: id})

    document.getElementById('expenseNameUpdate').value = res.data.name;
    document.getElementById('expenseDescriptionUpdate').value = res.data.description;
    document.getElementById('expenseAmountUpdate').value = res.data.amount;
    document.getElementById('expenseTypeUpdate').value = res.data.type;
    document.getElementById('expense-date-update').value = res.data.expense_date;

};
async function updateExpense(){
    let expenseId = document.getElementById('expenseUpdateID').value;
    let expenseName = document.getElementById('expenseNameUpdate').value;
    let expenseDescription = document.getElementById('expenseDescriptionUpdate').value;
    let expenseAmount = document.getElementById('expenseAmountUpdate').value;
    let expenseImage = document.getElementById('expenseImageUpdate').files[0];
    let expenseImagePath = document.getElementById('expenseImageUpdateFilePath').value;
    let expenseType = document.getElementById('expenseTypeUpdate').value;
    let expenseDate = document.getElementById('expense-date-update').value;

    if(expenseName.length === 0){
        errorToast("Expense name is required");
    }
    else if(expenseDescription.length === 0){
        errorToast("Expense description is required");
    }
    else if(expenseAmount.length === 0){
        errorToast("Expense amount is required");
    }
    else if(expenseType.length === 0){
        errorToast("Expense type is required");
    }
    else if(expenseDate.length === 0){
        errorToast("Expense date is required");
    }
    else{
        document.getElementById('expense-update-modal-close').click();
        let formData = new FormData();
        formData.append('id', expenseId);
        formData.append('name', expenseName);
        formData.append('description', expenseDescription);
        formData.append('amount', expenseAmount);
        formData.append('image_path', expenseImagePath);
        formData.append('type', expenseType);
        formData.append('expense_date', expenseDate);
        formData.append('file_path', expenseImagePath);

        if(expenseImage){
            formData.append('img', expenseImage);
        }

        let res = await axios.post("/update-expense", formData);

        if(res.status === 200){
            successToast("Expense updated successfully");
            document.getElementById('expense-update').reset();
            document.getElementById('expense-update-modal-close').click();
            await getExpenses();
        }
        else{
            errorToast("Something went wrong");
        }
    }
}


</script>

<style>
    img#updateExpenseImg {
        height: auto;
        width: 15%;
        margin: 10px;
    }

        /* #expenseCreate .modal-dialog {
        max-width: 40%;
        width: 45%;
        margin: 0 auto;
    } */

    .mb-5 {margin-bottom: 22px !important;}

</style>
