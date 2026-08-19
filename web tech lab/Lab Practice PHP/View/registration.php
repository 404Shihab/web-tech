<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration Page</title>
</head>
<body>
    <form action="">
        <table>
            <tr>
                <td><label for="name">Username</label></td>
                <td><input type="text" name="name" id="name"></td>
            </tr>
            <tr>
                <td><label for="password">Password</label></td>
                <td><input type="password" name="password" id="password"></td>
                
            </tr>
            <tr>
                <td><label for="conPassword">Confirm Password</label></td>
                <td><input type="password" name="conPassword" id="conPassword"></td>
            </tr>
            <tr>
                <td><label for="address">Address</label></td>
                <td><input type="text" name="address" id="address"></td>
            </tr>
            <tr>
                <td><label for="nid">NID Document</label></td>
                <td><input type="file" name="nid" id="nid"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="checkbox" name="remember"  id="remember" value="1">
                    <label for="remember">Remember me</label>
                </td>
            </tr>
        </table>
        <input type="submit" value="REGISTER">
    </form>
</body>
</html>