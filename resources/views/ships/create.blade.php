<form action="{{ route('ships.store') }}" method="POST">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Registration Number:</label><br>
    <input type="text" name="registration_number" required><br><br>

    <label>Capacity (Tonnes):</label><br>
    <input type="number" name="capacity_in_tonnes" step="0.01" required><br><br>

    <label>Type:</label><br>
    <input type="text" name="type"><br><br>

    <button type="submit" class="btn">Save</button>
</form>

