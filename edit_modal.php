<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-gradient-to-br from-yellow-100 to-orange-100 p-6 rounded-3xl shadow-2xl w-96">
        <h2 class="text-2xl font-bold mb-5 text-center text-yellow-700 drop-shadow">Edit User</h2>
        <form action="update.php" method="post" class="space-y-3">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="name" id="edit_name" placeholder="Name" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400" required>
            <input type="email" name="email" id="edit_email" placeholder="Email" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400" required>
            <input type="text" name="phone" id="edit_phone" placeholder="Phone" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400">
            <input type="text" name="address" id="edit_address" placeholder="Address" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400">
            <input type="number" name="age" id="edit_age" placeholder="Age" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400">
            <select name="gender" id="edit_gender" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            <input type="text" name="occupation" id="edit_occupation" placeholder="Occupation" class="border p-2 rounded-lg w-full focus:ring-2 focus:ring-yellow-400">
            <div class="flex justify-end gap-2 mt-3">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-400 text-white rounded-lg hover:bg-yellow-500 transition">Update</button>
            </div>
        </form>
    </div>
</div>
