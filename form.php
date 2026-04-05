<html>
    <head>
        <title> Form </title>
    </head>
    <body>
        <form action="controller/form.php" method="POST">
            <label for="Name" > Name: </label>
            <input type="text" name="Name" id="name" required>
            <br>
            <br>
            <label for="Age" > Age: </label>
            <input type="number" name="Age" id="age" required>
            <br>
            <br>
            <label for="Email" > Email: </label>
            <input type="email" name="Email" id="email" required>   
            <br>
            <br>
            <label for="Position"> Posititon: </label>
            <select name="Position" id="position" required>
                <option value="">Select Position</option>
                <option value="Manager">Manager</option>
                <option value="Developer">Developer</option>
                <option value="Designer">Designer</option>
                <option value="Tester">Tester</option>
            </select>
            <br>
            <br>
            <button type="submit" > Submit </button>
        </form>
    </body>
</html>