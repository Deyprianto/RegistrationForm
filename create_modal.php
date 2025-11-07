<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-gradient-to-br from-green-100 to-blue-100 p-6 rounded-3xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold mb-5 text-center text-green-700 drop-shadow">Add New User</h2>
        <form action="insert.php" method="post" class="space-y-3">
            <input type="text" name="name" placeholder="Name" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400" required>
            <input type="email" name="email" placeholder="Email" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400" required>
            <input type="text" name="phone" placeholder="Phone" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400">
            <input type="text" name="address" placeholder="Address" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400">
            <input type="number" name="age" placeholder="Age" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400">
            <select name="gender" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="text" name="occupation" placeholder="Occupation" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-green-400">
            <div class="flex justify-end gap-2 mt-3">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">Add</button>
            </div>
        </form>
    </div>
</div>
