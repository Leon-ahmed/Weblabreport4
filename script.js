function confirmDelete() {

    return confirm(
        "Are you sure you want to delete this student?"
    );

}


function validateForm() {

    let name = document.getElementById("name").value;

    name = name.trim();

    if (name.length < 3) {

        alert("Name must contain at least 3 characters.");

        return false;
    }

    return true;
}