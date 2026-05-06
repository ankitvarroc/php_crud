<!DOCTYPE html>
<html>
<head>
    <title>Survey Form</title>
</head>
<body>

<h2>Survey Form</h2>

<form method="POST" action="/pay">
    @csrf

    Name: <input type="text" name="name"><br><br>

    Mobile: <input type="text" name="mobile"><br><br>

    Email: <input type="email" name="email"><br><br>

    Gender:
    <select name="gender">
        <option>Male</option>
        <option>Female</option>
    </select><br><br>

    Marital Status:
    <select name="marital_status" id="marital_status">
        <option value="single">Single</option>
        <option value="married">Married</option>
    </select><br><br>

    <div id="father_field">
        Father Name: <input type="text" name="father_name"><br><br>
    </div>

    <div id="husband_field" style="display:none;">
        Husband Name: <input type="text" name="husband_name"><br><br>
    </div>

    Children:
    <select id="children" name="children">
        <option value="no">No</option>
        <option value="yes">Yes</option>
    </select><br><br>

    <div id="children_fields" style="display:none;">
        Number of Children: <input type="number" id="children_count"><br><br>

        <div id="children_details"></div>
    </div>

    <button type="submit">Submit</button>
</form>

<script>
document.getElementById("marital_status").addEventListener("change", function() {
    if (this.value === "married") {
        document.getElementById("husband_field").style.display = "block";
        document.getElementById("father_field").style.display = "none";
    } else {
        document.getElementById("husband_field").style.display = "none";
        document.getElementById("father_field").style.display = "block";
    }
});

document.getElementById("children").addEventListener("change", function() {
    if (this.value === "yes") {
        document.getElementById("children_fields").style.display = "block";
    } else {
        document.getElementById("children_fields").style.display = "none";
    }
});

document.getElementById("children_count").addEventListener("input", function() {
    let count = this.value;
    let container = document.getElementById("children_details");
    container.innerHTML = "";

    for (let i = 1; i <= count; i++) {
        container.innerHTML += `
            Child ${i} Name: <input type="text" name="children_names[]"><br>
            Child ${i} Age: <input type="number" name="children_ages[]"><br><br>
        `;
    }
});
</script>

</body>
</html>