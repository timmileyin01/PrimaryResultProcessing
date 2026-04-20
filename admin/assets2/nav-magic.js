

const li1 = document.getElementById('li1');
const li2 = document.getElementById('li2');
const li3 = document.getElementById('li3');
const li4 = document.getElementById('li4');
const li5 = document.getElementById('li5');
const li6 = document.getElementById('li6');



const dashboard = document.body.classList.contains('dashboard');
const results = document.body.classList.contains('results');
const subjects = document.body.classList.contains('subjects');
const students = document.body.classList.contains('students');
const staff = document.body.classList.contains('staff');
const settings = document.body.classList.contains('settings');





if (dashboard) {
    
    li1.classList.add('active');
    li2.classList.remove('active');
    li3.classList.remove('active');
    li4.classList.remove('active');
    li5.classList.remove('active');
}

if(results) {
    li1.classList.remove('active');
    li2.classList.add('active');
    li3.classList.remove('active');
    li4.classList.remove('active');
    li5.classList.remove('active');
}
if(subjects) {
    li1.classList.remove('active');
    li2.classList.remove('active');
    li3.classList.add('active');
    li4.classList.remove('active');
    li5.classList.remove('active');
}
if(students) {
    li1.classList.remove('active');
    li2.classList.remove('active');
    li3.classList.remove('active');
    li4.classList.add('active');
    li5.classList.remove('active');
}
if(settings) {
    li1.classList.remove('active');
    li2.classList.remove('active');
    li3.classList.remove('active');
    li4.classList.remove('active');
    li5.classList.add('active');
}
if(staff) {
    li1.classList.remove('active');
    li2.classList.remove('active');
    li3.classList.remove('active');
    li4.classList.remove('active');
    li5.classList.remove('active');
    li6.classList.add('active');
}




/*
const pool = document.body.classList.contains('dashboard');

alert(pool);

*/








