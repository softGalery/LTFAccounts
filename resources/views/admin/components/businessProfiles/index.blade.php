
<section style="background-color: #eee;">
  <div class="container py-5">
    <div class="row">
      <div class="col">
        <nav aria-label="breadcrumb" class="bg-body-tertiary rounded-3 p-3 mb-4">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item active" aria-current="page">User Profile</li>
          </ol>
        </nav>
      </div>
    </div>

    <div id="myProfileList">

    </div>

  </div>
</section>
<script>
    getMyProfile();
    async function getMyProfile(){
        let res = await axios.get("/my-profile");
        let tableList = $('#myProfileList');

        res.data.forEach( function (profileItem, index) {
            let row = `
                <div class="row">
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <img src="${profileItem['company_logo']}" alt="avatar"
                            class="rounded-circle img-fluid" style="width: 150px;">
                            <h5 class="my-3">${profileItem['owner_name']}</h5>
                            <p class="text-muted mb-1">${profileItem['company_name']}</p>
                            <p class="text-muted mb-4">${profileItem['company_address']}</p>
                            <div class="d-flex justify-content-center mb-2">
                            <button data-id="${profileItem['id']}" data-path="${profileItem['company_logo']}" type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary ms-1">Update</button>
                            </div>
                        </div>
                    </div>  
                </div>
                <div class="col-lg-8">
                    <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Full Name</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">${profileItem['owner_name']}</p>
                        </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Company Name</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['company_name']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Email</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">${profileItem['company_email']}</p>
                        </div>
                        </div>
                        <hr>
                        <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Phone</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">${profileItem['company_phone']}</p>
                        </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Address</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['company_address']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Country</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['country']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Currency</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['currency']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Business Type</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['business_type']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Tax ID</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['tax_id']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">VAT ID</p>
                            </div>
                            <div class="col-sm-9">
                                <p class="text-muted mb-0">${profileItem['vat_id']}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <p class="mb-0">Website</p>
                            </div>
                            <div class="col-sm-9">
                                <a href="${profileItem['website']}" target="_blank" class="btn btn-primary mt-2">${profileItem['website']}</a>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                `;
            tableList.append(row);
        });

    }
</script>