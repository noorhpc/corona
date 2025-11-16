function confirmDelete(name){
    return confirm("Are you sure you want to delete " + name + "?");
}

function validateForm(formId){
    var form = document.getElementById(formId);
    var inputs = form.querySelectorAll('input, select');
    for(var i=0;i<inputs.length;i++){
        if(inputs[i].hasAttribute('required') && inputs[i].value==''){
            alert('Please fill all required fields.');
            return false;
        }
    }
    return true;
}
