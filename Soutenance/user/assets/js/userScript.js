
/* ------------- fetch wilayas ---------------- */

let data = [];

// تحميل الولايات
fetch('../Wilaya_Of_Algeria.json')
  .then(res => res.json())
  .then(wilayas => {
    data = wilayas;
    const wilayaAdd = document.getElementById('wilaya_add');
    wilayas.forEach(wilaya => {
      const option = document.createElement('option');
      option.value = wilaya.code;
      option.textContent = wilaya.ar_name;
      wilayaAdd.appendChild(option);
    });
  });

  /* ---------------- fetch communes ----------------- */

// عند تغيير الولاية
document.getElementById('wilaya_add').onchange = function () {
  fetchCommunes(this.value);
};

// تحميل البلديات حسب الولاية المختارة
function fetchCommunes(wilayaCode) {
  fetch('../communes.json')
    .then(resp => resp.json())
    .then(communes => {
      const communeAdd = document.getElementById('commune_add');
      
      // تنظيف الخيارات السابقة
      communeAdd.innerHTML = '';

      // تعبئة البلديات التي تنتمي للولاية المحددة
      communes.forEach(commune => {
        if (wilayaCode == commune.id_wilaya) {
          const option = document.createElement('option');
          option.value = commune.nom_ar;
          option.textContent = commune.nom_ar;
          communeAdd.appendChild(option);
        }
      });
    });
}

