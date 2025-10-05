$(document).ready(function(){
  showDonation();
  showDemandes();
})

/* -------------- create account validation ------------------- */

function PhoneValidation(){
  let number = $("#phone").val();
  $.ajax({
    url: './create_account_validation.php',
    type: 'post',
    data: {
      phone : number,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#phone").css('border-color', 'red');
      }else{
        $("#phone").css('border-color', 'green');
      }
    }
  })
}

function emailValidation(){
  let mail = $("#email").val();
  $.ajax({
    url: './create_account_validation.php',
    type: 'post',
    data: {
      email : mail,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#email").css('border-color', 'red');
      }else{
        $("#email").css('border-color', 'green');
      }
    }
  })
}

function passwordValidation(){
  let pass = $("#password").val();
  $.ajax({
    url: './create_account_validation.php',
    type: 'post',
    data: {
      password : pass,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(data.status === false){
        $("#password").css('border-color', 'red');
      }else{
        $("#password").css('border-color', 'green');
      }
    }
  })
}

function confirmPasswordValidation(){
  let cPassword = $("#confirm-password").val();
  let password = $("#password").val();
  $.ajax({
    url: './create_account_validation.php',
    type: 'post',
    data: {
      confirmPassword : cPassword,
      pass : password
    },
    success: function(data){
      let result = JSON.parse(data);
      if(result.status == true){
        $("#confirm-password").css('border-color', 'green');
      }else{
        $("#confirm-password").css('border-color', 'red');
      }

    }
  })
}

function createUserAccount(event){
  event.preventDefault();
  let Name = $("#name").val();
  let Phone = $("#phone").val();
  let Email = $("#email").val();
  let Password = $("#password").val();
  let ConfirmPassword = $("#confirm-password").val();
  let wilayaUser = $("#wilaya_user").val();
  let communeUser = $("#commune_user").val();
  $.ajax({
    url: './create_user_account.php',
    type: 'post',
    data: {
      name : Name,
      phone : Phone,
      email : Email,
      password : Password,
      confirmPassword : ConfirmPassword,
      wilaya : wilayaUser,
      commune : communeUser
    },
    success: function(res){
      let data = JSON.parse(res);
      $("#alert").html(data.message);
      if(data.status){
        $("#alert").removeClass('text-danger').addClass('text-success');
        setTimeout(() => {
          window.location.href = 'login.php'
        }, 1000);
      }else{
        $("#alert").removeClass('text-success').addClass('text-danger');
      }
    }
  })
}

function login(event){
  event.preventDefault();
  let email = $("#email_log").val();
  let password = $("#password_log").val();
  $.ajax({
    url: './login.php',
    type: 'post',
    data: {
      emailLog : email,
      passwordLog : password,
    },
    success: function(res){
      let data = JSON.parse(res);
      if(!data.status){
        $("#alert").html(data.message);
      }else{
        window.location.href = './user/profile.php';
      }
    }
  })
}

/* ------------ fetch wilayas -------------- */

let data = [];

// تحميل الولايات
fetch('./Wilaya_Of_Algeria.json')
  .then(res => res.json())
  .then(wilayas => {
    data = wilayas;
    const wilayaAdd = document.getElementById('wilaya_donation');
    wilayas.forEach(wilaya => {
      const option = document.createElement('option');
      option.value = wilaya.code;
      option.textContent = wilaya.ar_name;
      wilayaAdd.appendChild(option);
    });
  });

function showDonation(){
  let Show = true;
  $.ajax({
    url: './show_donations.php',
    type: 'post',
    data: {
      show : Show,
    },
    success: function(data){
      $("#donationsGrid").html(data);
    }
  })
}

function donationsCategorySearch(){
  let categorydonation = $("#category_donation").val();
  let wilayadonation = $("#wilaya_donation").val();
  $.ajax({
    url: './show_donations.php',
    type: 'post',
    data: {
      searchCategory : categorydonation,
      searchWilaya : wilayadonation,
    },
    success: function(data){
      $("#donationsGrid").html(data);
    }
  })

}

function showDemandes(){
  let show = true;
  $.ajax({
    url: './show_demandes.php',
    type: 'post',
    data: {
      showDemandes : show,
    }, 
    success: function(data){
      $("#demandesGrid").html(data);
    }
  })
}

function searchDemandes(){
  let categoryDemande = $("#category_donation").val();
  let wilayaDemande = $("#wilaya_donation").val();
  $.ajax({
    url: './show_demandes.php',
    type: 'post',
    data: {
      categorySearch : categoryDemande,
      wilayaSearch : wilayaDemande,
    },
    success: function(data){
      $("#demandesGrid").html(data);
    }
  })
}

/*---------------- Add Products To Notifications ------------------ */

function AddProductsPending(productsId){
  $.ajax({
    url: './products_pending.php',
    type: 'post',
    data: {
      productID : productsId,
    },
    success: function(res){
      alert(res);
    }
  })
}

/* ----------------- fetch wilaya for create account form -------------------- */

let result = [];

fetch('./Wilaya_Of_Algeria.json')
  .then(res => res.json())
    .then(wilayas => {
      result = wilayas;
      const wilayaUser = document.getElementById('wilaya_user');
      wilayas.forEach(wilaya => {
        const option = document.createElement('option');
        option.textContent = wilaya.ar_name;
        option.value = wilaya.code;
        wilayaUser.appendChild(option);
      })
    })

document.getElementById('wilaya_user').onchange = function () {
  communeUser(this.value);
};

function communeUser(wilayaCode){

  fetch('./communes.json')
    .then(res => res.json())
      .then(communes => {
        const communeUser = document.getElementById('commune_user');
        communeUser.innerHTML = '';
        communes.forEach(commune => {
          if (wilayaCode == commune.id_wilaya){
          const option = document.createElement('option');
          option.textContent = commune.nom_ar;
          option.value = commune.nom_ar;
          communeUser.appendChild(option);
        }
        })
      })
}