<div class="modal fade" id="expenseCreate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog col-12 col-lg-10">
        <div class="modal-content col-12">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Expense</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body col-12">
                <form id="expense-save">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col border-end">
                                <div class="mb-5">
                                    <label for="recipient-name" class="col-form-label">Name:</label>
                                    <input type="text" class="form-control" id="expenseName">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Description:</label>
                                    <textarea class="form-control" id="expenseDescription"></textarea>
                                </div>
                                <div class="mb-5">
                                    <label for="recipient-name" class="col-form-label">Amount:</label>
                                    <input type="text" class="form-control" id="expenseAmount">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Voucher:</label>
                                    <img class="w-15" id="newExpenseImg" src="{{asset('assets/images/default.jpg')}}"/>
                                    <input oninput="newExpenseImg.src=window.URL.createObjectURL(this.files[0])" type="file" class="form-control addCatName" id="expenseImage">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Type:</label>
                                    <select class="form-select addCatName" id="expenseType">
                                        <option value="" selected>Choose Type</option>
                                        <option >cash</option>
                                        <option >bank</option>
                                        <option >accounts_receivable</option>
                                    </select>
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">date:</label>
                                    <input type="date" class="form-control" id="expense-date">
                                </div>
                            </div>
                            <!-- <div class="col">
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Price:</label>
                                    <input type="number" class="form-control" id="expense-price">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Purchases date:</label>
                                    <input type="date" class="form-control" id="expense-purchases-date">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Estimated Life:</label>
                                    <input type="number" class="form-control" id="expense-estimated-life">
                                </div>
                                <div class="mb-5">
                                    <label for="message-text" class="col-form-label">Location:</label>
                                    <input class="form-control" id="expense-purchases-location">
                                </div>
                            </div> -->
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="expense-modal-close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="createExpense()" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
<script>
    async function createExpense(){ 
        let expenseName =  document.getElementById('expenseName').value;
        let expenseDescription =  document.getElementById('expenseDescription').value;
        let expenseAmount =  document.getElementById('expenseAmount').value;
        let expenseImage =  document.getElementById('expenseImage').files[0];
        let expenseType =  document.getElementById('expenseType').value;
        let expenseDate =  document.getElementById('expense-date').value;
        if(expenseName.length===0){
            errorToast('Please enter expense name');
        }
        else if(expenseDescription.length===0){
            errorToast('Please enter expense description');
        }
        else if(expenseAmount.length===0){
            errortoast('Please enter expense amount');
        }
        else if(!expenseImage){
            errorToast('Please enter image');
        }
        else if(expenseType.length===0){
            errorToast('Choice type');
        }
        else if(expenseDate.length===0){
            errorToast('Enter date');
        }
        else{
            document.getElementById('expense-modal-close').click();
            let formData = new FormData();
            formData.append('name', expenseName);
            formData.append('description', expenseDescription);
            formData.append('amount', expenseAmount);
            formData.append('img', expenseImage);
            formData.append('type', expenseType);
            formData.append('expense_date', expenseDate);

            loaderShow();
            let res = await axios.post("/expense-create", formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                });
            loaderHide();

            if (res.status===201){
                successToast("Expense Added Successfully");
                document.getElementById('expense-save').reset();

                await getExpenses();
            }
            else {
                errorToast("Expense is not added")
            }
        }

    }
</script>

<style>
    img#newExpenseImg {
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
