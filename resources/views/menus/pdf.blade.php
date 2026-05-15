<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cafe Menu</title>
</head>
<body>
    <table>
                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Item Name</td>
                                <td>Category</td>
                                <td>Price</td>
                                <td>Description</td>
                                <td>Availability</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $menu)
                            <tr>
                                <td>{{ $menu->id }}</td>
                                <td>{{ $menu->item_name }}</td>
                                <td>{{ $menu->category }}</td>
                                <td>{{ $menu->price }}</td>
                                <td>{{ $menu->description }}</td>
                                <td>{{ $menu->availability }}</td>
                                
                            </tr>
                            
                        </tbody>
                    </table>
</body>
</html>