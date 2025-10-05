$(document).ready(function(){
    ShowCategories();
    ProductsNotifications();
    ShowConfirmedOrders();
    AdminDonations();
    adminUsers();
})

/* ------------------ categories ------------------------- */

function ShowCategories(){
    let show = true;
    $.ajax({
        url: '../admin/manip_categories.php',
        type: 'post',
        data: {
            showCategories : show,
        },
        success: function(data){
            $("#cards-grid").html(data);
        }
    })
}


function AddCategorie(){

    let categorie = $("#category_name").val();
    $.ajax({
        url: '../admin/manip_categories.php',
        type: 'post',
        data: {
            categorieName : categorie,
        },
        success: function(data){
            //alert(data);
            ShowCategories();
        }
    })
}

function DeleteCategory(id){
    $.ajax({
        url: '../admin/manip_categories.php',
        type: 'post',
        data: {
            DeleteID : id
        },
        success: function(){
            ShowCategories();
            $("#dlt_category").modal('hide');
        }
    })

}

function ConfirmDeleteCategory(id){

    $("#dlt_category").modal('show');

    let confirm = document.getElementById("conf_delet_cat");
    confirm.onclick = function(){
        DeleteCategory(id);
    }

}

function getEditCategoryInfo(id){
    $("#edit_category").modal('show');
    $.ajax({
        url: '../admin/manip_categories.php',
        type: 'post',
        data: {
            catID : id,
        },
        success: function(res){
            let data = JSON.parse(res);
            let id = data.id;
            let categorie = data.categorie_name;
            $("#editCategoryName").val(categorie);
            $("#hiddenID").val(id);
        }
    })
}

function EditCategory(){

    let EditCategoryName = $("#editCategoryName").val();
    let hiddenID = $("#hiddenID").val();
    $.ajax({
        url: '../admin/manip_categories.php',
        type: 'post',
        data: {
            editCategoryName : EditCategoryName,
            HiddenId : hiddenID,
        },
        success: function(data){
            $("#edit_category").modal('hide');
            ShowCategories();
        }
    })
}

/* -------------- Products notifications ---------------- */

function ProductsNotifications(){
    setInterval(() => {
        let notifications = true;
        $.ajax({
            
            url: '../admin/get_notifications.php',
            type: 'post',
            data: {
                ntf : notifications,
            },
            success: function(data){
                $(".ntf").html(data);
            } 
        })
    }, 5000);
}

/* --------------- Show Confirmed Orders ------------------ */

function ShowConfirmedOrders(){
    let show = true;
    $.ajax({
        url: '../admin/showConfirmed.php',
        type: 'post',
        data: {
            showConfirmed : show,
        },
        success: function(data){
            $("#cardsContainer").html(data);
        }
    })
}

/* ---------------- Search Show Confirmed ----------------- */

function searchShowConfirmed(){
    let search = $("#searchInput").val();
    $.ajax({
        url: '../admin/showConfirmed.php',
        type: 'post',
        data:{
            searchConfirmed : search,
        },
        success: function(data){
            $("#cardsContainer").html(data);
        }
    })
}

/* ----------------- Admin Donations ----------------- */

function AdminDonations(){
    let show = true;
    $.ajax({
        url: '../admin/show_adm_donations.php',
        type: 'post',
        data: {
            showDonations : show,
        },
        success: function(data){
            $("#admDonationGrid").html(data);
        }
    })
}

/* --------------- Search Admin Donations --------------- */

function SearchAdminDonations(){
    let searchDon = $("#searchUserDon").val();
    $.ajax({
        url: '../admin/show_adm_donations.php',
        type: 'post',
        data: {
            searchDonation : searchDon,
        },
        success: function(data){
            $("#admDonationGrid").html(data);
            
        }
    })
}

/* ----------------- Admin users ----------------- */

function adminUsers(){
    let show = true;
    $.ajax({
        url : '../admin/show_users.php',
        type : 'post',
        data : {
            showUsers : show,
        },
        success: function(data){
            $("#admin_users").html(data);
        }
    })
}