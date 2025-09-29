import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const createcompany = document.querySelector('.createcompany');
const createcompanyview = document.querySelector('.createcompanyview');

createcompany.addEventListener('click',()=>{
    createcompanyview.classList.toggle('hidden');
})

const cancel = document.querySelector('.cancel');

cancel.addEventListener('click',()=>{
    createcompanyview.classList.toggle('hidden');
})


const jobpost = document.querySelector('.jobpost');
const jobpostform = document.querySelector('.jobpostform');
const jobpostformcancel = document.querySelector('.jobpostformcancel');

jobpost.addEventListener('click',()=>{
    jobpostform.classList.toggle('hidden');
})

jobpostformcancel.addEventListener('click',()=>{
    jobpostform.classList.toggle('hidden');
})
