$(document).ready(function(){
    showConfirmedDon();
    showTousMesDon();
    showConfirmedDemandes();
})


/* ------------------- Show Confirmed Dons ------------------- */

function showConfirmedDon(){
  let show = true;
  $.ajax({
    url: '../user/show_confirmed_dons.php',
    type: 'post',
    data: {
      showConfirmedDons : show,
    },
    success: function(data){
      $("#confirmed_dons").html(data);
    }
  })
}


/* ------------------- Show All Mes Dons ------------------- */

function showTousMesDon(){
  let show = true;
  $.ajax({
    url: '../user/show_mes_dons.php',
    type: 'post',
    data: {
      showMesDons : show,
    },
    success: function(data){
      $("#mes_dons").html(data);
    }
  })
}

/* ----------------- Delete Mes Dons ---------------- */

function deleteMesDons(id){
    $.ajax({
        url: '../user/delete_mes_dons.php',
        type: 'post',
        data: {
            deleteID : id
        },
        success: function(){
            showTousMesDon();
        }
    })
}

function confirmDeleteDons(id){
    if(confirm("هل تريد حقا حذف هذا التبرع") == true){
        deleteMesDons(id)
    }
    
}

/* ------------------ Update mes dons --------------------- */

function getData(id){
  $("#updateModal").modal('show');
  $.ajax({
    url: '../user/getData.php',
    type: 'post',
    data: {
      dataID : id
    },
    success: function(data){
      let res = JSON.parse(data);
      let editID = res.id;
      let donNAme = res.don_name;
      let category = res.categorie_name;
      $("#update_hidden_id").val(editID);
      $("#update_name").val(donNAme);
    }
  })

}

function updateData(){
  let id = $("#update_hidden_id").val();
  let name = $("#update_name").val();

  $.ajax({
    url: '../user/editDon.php',
    type: 'post',
    data: {
      ID : id,
      donname : name,
    },
    success: function(data){
     $("#updateModal").modal('hide');
     showTousMesDon();
       alert(data);
    }
  })
}

/* -------------- update account validation ------------------- */

function PhoneValidation(){
  let number = $("#edit_phone").val();
  $.ajax({
    url: '../user/edit_account_validation.php',
    type: 'post',
    data: {
      phone : number,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#edit_phone").css('border-color', 'red');
      }else{
        $("#edit_phone").css('border-color', 'green');
      }
    }
  })
}

function emailValidation(){
  let mail = $("#edit_email").val();
  $.ajax({
    url: '../user/edit_account_validation.php',
    type: 'post',
    data: {
      email : mail,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#edit_email").css('border-color', 'red');
      }else{
        $("#edit_email").css('border-color', 'green');
      }
    }
  })
}

function passwordValidation(){
  let pass = $("#edit_password").val();
  $.ajax({
    url: '../user/edit_account_validation.php',
    type: 'post',
    data: {
      password : pass,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#edit_password").css('border-color', 'red');
      }else{
        $("#edit_password").css('border-color', 'green');
      }
    }
  })
}

/* --------------- edit account ------------------*/

function editAccount(){
  let editid = $("#hidden_user_id").val();
  let newname = $("#edit_fullName").val();
  let newmail = $("#edit_email").val();
  let newphone = $("#edit_phone").val();
  let newpassword = $("#edit_password").val();
  let oldpassword = $("#old_password").val();
  
  $.ajax({
    url: '../user/edit_account.php',
    type: 'post',
    data: {
      editID : editid,
      newName : newname,
      newMail : newmail,
      newPhone : newphone,
      newPassword : newpassword,
      oldPassword : oldpassword,
    },
    success: function(data){
      $("#editModal").modal('hide');
      $("#edit_alert").css('display', 'block');
      $("#edit_alert").html(data);
      if(data === "تم تغيير المعلومات بنجاح"){
        setTimeout(() => {
          window.open('http://localhost/Soutenance/user/profile.php', '_self');
        }, 2000);
      }
    }
  })
}

/* ----------------- Show Confirmed Demandes --------------------- */

function showConfirmedDemandes(){
  let shwo = true;
  $.ajax({
    url : '../user/show_confirmed_demandes.php',
    type : 'post',
    data : {
      showDemandes : shwo
    },
    success: function(data){
      $("#confirmed_demandes").html(data)
    }
  })
}