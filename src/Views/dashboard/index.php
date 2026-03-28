<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
    <p class="text-gray-500 text-sm mt-1">A high-level summary of your family tree records.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Members</p>
            <h3 class="text-2xl font-bold text-gray-900"><?php echo $stats['total']; ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div class="w-full">
            <p class="text-sm font-medium text-gray-500">Gender</p>
            <div class="flex justify-between items-end mt-1">
                <div>
                    <span class="text-lg font-bold text-gray-900"><?php echo $stats['male']; ?></span>
                    <span class="text-xs text-gray-500 ml-1">Male</span>
                </div>
                <div>
                    <span class="text-lg font-bold text-gray-900"><?php echo $stats['female']; ?></span>
                    <span class="text-xs text-gray-500 ml-1">Female</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Alive</p>
            <h3 class="text-2xl font-bold text-gray-900"><?php echo $stats['alive']; ?></h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Deceased</p>
            <h3 class="text-2xl font-bold text-gray-900"><?php echo $stats['deceased']; ?></h3>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
        <h3 class="text-lg font-bold text-gray-800">Recently Added</h3>
    </div>
    
    <div class="divide-y divide-gray-100">
        <?php if (!empty($recentMembers)): ?>
            <?php foreach ($recentMembers as $member): ?>
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-brand-blue bg-opacity-10 rounded-full flex items-center justify-center text-brand-blue font-bold">
                            <?php echo substr(htmlspecialchars($member['name']), 0, 1); ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">
                                <?php echo htmlspecialchars($member['name']); ?>
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <?php echo $member['gender']; ?> • <?php echo $member['status']; ?>
                            </p>
                        </div>
                    </div>
                    <a href="/family-tree-app/public/members" class="text-sm text-brand-blue hover:underline">View</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="px-6 py-8 text-center text-gray-500 text-sm">
                No members have been added yet. 
            </div>
        <?php endif; ?>
    </div>
</div>