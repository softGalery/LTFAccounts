<div class="modal fade" id="expenseDelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog col-12 col-lg-10">
        <div class="modal-content col-12">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Expense</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body col-12">
                <form id="expense-delete">
                    <div class="container text-center">
                        <div class="row align-items-start">

                            <div class="col">
                                <h1 class="text-danger">Once delete, you can't get it back</h1>
                                <div class="mb-5">
                                    <input class="d-none" id="expenseDeleteID" />
                                    <input class="d-none" id="expenseDeleteFilePath" />
                                </div>

                            </div>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="expense-delete-modal-close" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="deleteExpense()" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    async function deleteExpense() {
        let expenseId = document.getElementById('expenseDeleteID').value;
        let expensePath = document.getElementById('expenseDeleteFilePath').value;
        document.getElementById('expense-delete-modal-close').click();

        let res = await axios.post("/delete-expense", {id:expenseId, file_path:expensePath})
        if(res.data===1){
            successToast("Expense Deleted Successfully")
            document.getElementById('expense-delete').reset();
            await getExpenses();
        }
        else{
            errorToast("Expense is not deleted!")
        }
    }
</script>