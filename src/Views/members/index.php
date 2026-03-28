<div x-data="{ 
    showModal: false, 
    modalTitle: 'Add New Family Member',
    form: { id: '', name: '', gender: 'Male', status: 'Alive', birth_date: '', sort_order: '0', father_id: '', mother_id: '', spouse_id: '' },
    
    openAdd() {
        this.modalTitle = 'Add New Family Member';
        this.form = { id: '', name: '', gender: 'Male', status: 'Alive', birth_date: '', sort_order: '0', father_id: '', mother_id: '', spouse_id: '' };
        this.showModal = true;
    },
    
    openEdit(member) {
        this.modalTitle = 'Edit Family Member';
        this.form = {
            id: member.id, name: member.name, gender: member.gender, status: member.status,
            birth_date: member.birth_date || '', sort_order: member.sort_order || '0',
            father_id: member.father_id || '', mother_id: member.mother_id || '', spouse_id: member.spouse_id || ''
        };
        this.showModal = true;
    }
}">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
        <h2 class="text-2xl font-bold text-gray-800">Family Members</h2>
        
        <div class="flex items-center space-x-4 w-full md:w-auto">
            <form action="/family-tree-app/public/members" method="GET" class="flex w-full md:w-auto">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name..." class="rounded-l-2xl border-gray-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue p-2 border text-sm w-full md:w-48 outline-none">
                <button type="submit" class="bg-gray-100 px-4 border border-l-0 border-gray-300 rounded-r-2xl text-gray-600 hover:bg-gray-200 transition">
                    Search
                </button>
            </form>

            <button @click="openAdd()" class="bg-brand-blue text-white px-4 py-2 rounded-2xl shadow hover:bg-blue-700 transition flex-shrink-0">
                + Add Member
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($paginatedMembers)): ?>
            <?php foreach ($paginatedMembers as $member): ?>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                    <div class="flex items-center space-x-4 overflow-hidden">
                        <div class="w-14 h-14 bg-gray-100 rounded-full flex-shrink-0 flex items-center justify-center text-gray-400">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div class="truncate">
                            <h3 class="text-lg font-semibold text-gray-900 truncate"><?php echo htmlspecialchars($member['name']); ?></h3>
                            <p class="text-sm text-gray-500">Child Order: <?php echo $member['sort_order']; ?></p>
                            <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full <?php echo $member['status'] === 'Alive' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600'; ?>">
                                <?php echo $member['status']; ?>
                            </span>
                        </div>
                    </div>
                    <button @click="openEdit(<?php echo htmlspecialchars(json_encode($member)); ?>)" class="text-brand-blue hover:text-blue-800 p-2 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-10 text-gray-500 bg-white rounded-2xl shadow-sm border border-gray-100">
                <?php echo !empty($search) ? 'No members found matching "' . htmlspecialchars($search) . '".' : 'No family members found. Click "Add Member" to start building your tree!'; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="mt-8 flex justify-center">
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="relative inline-flex items-center px-4 py-2 rounded-l-xl border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium <?php echo $i === $page ? 'text-brand-blue bg-blue-50 z-10' : 'text-gray-700 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="relative inline-flex items-center px-4 py-2 rounded-r-xl border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Next</a>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>

    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="showModal = false"></div>
            
            <div class="relative inline-block overflow-visible text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:w-full sm:max-w-lg sm:align-middle">
                <form action="/family-tree-app/public/members" method="POST" class="p-6">
                    <input type="hidden" name="id" x-model="form.id">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4" x-text="modalTitle"></h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="name" x-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue p-2 border">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Gender *</label>
                                <select name="gender" x-model="form.gender" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-blue p-2 border">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" x-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-blue p-2 border">
                                    <option value="Alive">Alive</option>
                                    <option value="Deceased">Deceased</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Birth Date</label>
                                <input type="date" name="birth_date" x-model="form.birth_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-blue p-2 border">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Child Order (1, 2, 3...)</label>
                                <input type="number" name="sort_order" x-model="form.sort_order" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-blue p-2 border">
                            </div>
                        </div>
                        
                        <div class="border-t pt-4 mt-4">
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Relationships</h4>
                            
                            <?php 
                            $fatherOptions = [['value' => '', 'text' => '-- None --']];
                            $motherOptions = [['value' => '', 'text' => '-- None --']];
                            $spouseOptions = [['value' => '', 'text' => '-- None --']];

                            foreach ($allMembers as $m) {
                                if ($m['gender'] === 'Male') $fatherOptions[] = ['value' => (string)$m['id'], 'text' => $m['name']];
                                if ($m['gender'] === 'Female') $motherOptions[] = ['value' => (string)$m['id'], 'text' => $m['name']];
                                $spouseOptions[] = ['value' => (string)$m['id'], 'text' => $m['name']];
                            }
                            
                            $fatherJson = htmlspecialchars(json_encode($fatherOptions), ENT_QUOTES, 'UTF-8');
                            $motherJson = htmlspecialchars(json_encode($motherOptions), ENT_QUOTES, 'UTF-8');
                            $spouseJson = htmlspecialchars(json_encode($spouseOptions), ENT_QUOTES, 'UTF-8');
                            ?>

                            <div class="space-y-3">
                                
                                <div>
                                    <label class="block text-xs text-gray-500">Father</label>
                                    <div x-data="{
                                        open: false, search: '', activeIndex: 0,
                                        options: <?php echo $fatherJson; ?>,
                                        get filteredOptions() { return this.search === '' ? this.options : this.options.filter(opt => opt.text.toLowerCase().includes(this.search.toLowerCase())); },
                                        get selectedText() { let selected = this.options.find(opt => opt.value == form.father_id); return selected ? selected.text : '-- None --'; },
                                        selectItem(val) { form.father_id = val; this.open = false; this.search = ''; },
                                        scrollToActive() {
                                            this.$nextTick(() => {
                                                const activeEl = this.$refs.listbox.querySelector(`[data-index='${this.activeIndex}']`);
                                                if (activeEl) activeEl.scrollIntoView({ block: 'nearest' });
                                            });
                                        }
                                    }" 
                                    x-init="$watch('open', value => { if(value) { activeIndex = 0; $nextTick(() => $refs.searchInput.focus()); } }); $watch('search', () => { activeIndex = 0; scrollToActive(); });" 
                                    class="relative mt-1">
                                        <input type="hidden" name="father_id" x-model="form.father_id">
                                        
                                        <div @click="open = !open" class="cursor-pointer block w-full rounded-md border-gray-300 shadow-sm p-2 border text-sm bg-white flex justify-between items-center hover:border-brand-blue">
                                            <span x-text="selectedText" class="truncate text-gray-700"></span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        
                                        <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg flex flex-col" style="display: none;">
                                            <div class="p-2 border-b border-gray-100 bg-gray-50 rounded-t-md">
                                                <input x-ref="searchInput" type="text" x-model="search" 
                                                    @keydown.arrow-down.prevent="if (activeIndex < filteredOptions.length - 1) { activeIndex++; scrollToActive(); }"
                                                    @keydown.arrow-up.prevent="if (activeIndex > 0) { activeIndex--; scrollToActive(); }"
                                                    @keydown.enter.prevent="if(filteredOptions.length > 0) selectItem(filteredOptions[activeIndex].value)"
                                                    @keydown.escape="open = false"
                                                    placeholder="Search name..." class="w-full border-gray-300 rounded-md p-1.5 text-sm outline-none border focus:border-brand-blue focus:ring-1 focus:ring-brand-blue">
                                            </div>
                                            <ul x-ref="listbox" class="overflow-y-auto max-h-40 rounded-b-md">
                                                <template x-for="(option, index) in filteredOptions" :key="option.value">
                                                    <li :data-index="index"
                                                        @click="selectItem(option.value)" 
                                                        @mouseenter="activeIndex = index"
                                                        class="px-3 py-2 text-sm cursor-pointer transition-colors" 
                                                        :class="activeIndex === index ? 'bg-brand-blue text-white' : (form.father_id == option.value ? 'bg-blue-50 text-brand-blue font-semibold' : 'text-gray-700')" 
                                                        x-text="option.text"></li>
                                                </template>
                                                <li x-show="filteredOptions.length === 0" class="px-3 py-2 text-sm text-gray-500">No results found</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs text-gray-500">Mother</label>
                                    <div x-data="{
                                        open: false, search: '', activeIndex: 0,
                                        options: <?php echo $motherJson; ?>,
                                        get filteredOptions() { return this.search === '' ? this.options : this.options.filter(opt => opt.text.toLowerCase().includes(this.search.toLowerCase())); },
                                        get selectedText() { let selected = this.options.find(opt => opt.value == form.mother_id); return selected ? selected.text : '-- None --'; },
                                        selectItem(val) { form.mother_id = val; this.open = false; this.search = ''; },
                                        scrollToActive() {
                                            this.$nextTick(() => {
                                                const activeEl = this.$refs.listbox.querySelector(`[data-index='${this.activeIndex}']`);
                                                if (activeEl) activeEl.scrollIntoView({ block: 'nearest' });
                                            });
                                        }
                                    }" 
                                    x-init="$watch('open', value => { if(value) { activeIndex = 0; $nextTick(() => $refs.searchInput.focus()); } }); $watch('search', () => { activeIndex = 0; scrollToActive(); });" 
                                    class="relative mt-1">
                                        <input type="hidden" name="mother_id" x-model="form.mother_id">
                                        
                                        <div @click="open = !open" class="cursor-pointer block w-full rounded-md border-gray-300 shadow-sm p-2 border text-sm bg-white flex justify-between items-center hover:border-brand-blue">
                                            <span x-text="selectedText" class="truncate text-gray-700"></span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        
                                        <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg flex flex-col" style="display: none;">
                                            <div class="p-2 border-b border-gray-100 bg-gray-50 rounded-t-md">
                                                <input x-ref="searchInput" type="text" x-model="search" 
                                                    @keydown.arrow-down.prevent="if (activeIndex < filteredOptions.length - 1) { activeIndex++; scrollToActive(); }"
                                                    @keydown.arrow-up.prevent="if (activeIndex > 0) { activeIndex--; scrollToActive(); }"
                                                    @keydown.enter.prevent="if(filteredOptions.length > 0) selectItem(filteredOptions[activeIndex].value)"
                                                    @keydown.escape="open = false"
                                                    placeholder="Search name..." class="w-full border-gray-300 rounded-md p-1.5 text-sm outline-none border focus:border-brand-blue focus:ring-1 focus:ring-brand-blue">
                                            </div>
                                            <ul x-ref="listbox" class="overflow-y-auto max-h-40 rounded-b-md">
                                                <template x-for="(option, index) in filteredOptions" :key="option.value">
                                                    <li :data-index="index"
                                                        @click="selectItem(option.value)" 
                                                        @mouseenter="activeIndex = index"
                                                        class="px-3 py-2 text-sm cursor-pointer transition-colors" 
                                                        :class="activeIndex === index ? 'bg-brand-blue text-white' : (form.mother_id == option.value ? 'bg-blue-50 text-brand-blue font-semibold' : 'text-gray-700')" 
                                                        x-text="option.text"></li>
                                                </template>
                                                <li x-show="filteredOptions.length === 0" class="px-3 py-2 text-sm text-gray-500">No results found</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs text-gray-500">Spouse</label>
                                    <div x-data="{
                                        open: false, search: '', activeIndex: 0,
                                        options: <?php echo $spouseJson; ?>,
                                        get filteredOptions() { return this.search === '' ? this.options : this.options.filter(opt => opt.text.toLowerCase().includes(this.search.toLowerCase())); },
                                        get selectedText() { let selected = this.options.find(opt => opt.value == form.spouse_id); return selected ? selected.text : '-- None --'; },
                                        selectItem(val) { form.spouse_id = val; this.open = false; this.search = ''; },
                                        scrollToActive() {
                                            this.$nextTick(() => {
                                                const activeEl = this.$refs.listbox.querySelector(`[data-index='${this.activeIndex}']`);
                                                if (activeEl) activeEl.scrollIntoView({ block: 'nearest' });
                                            });
                                        }
                                    }" 
                                    x-init="$watch('open', value => { if(value) { activeIndex = 0; $nextTick(() => $refs.searchInput.focus()); } }); $watch('search', () => { activeIndex = 0; scrollToActive(); });" 
                                    class="relative mt-1">
                                        <input type="hidden" name="spouse_id" x-model="form.spouse_id">
                                        
                                        <div @click="open = !open" class="cursor-pointer block w-full rounded-md border-gray-300 shadow-sm p-2 border text-sm bg-white flex justify-between items-center hover:border-brand-blue">
                                            <span x-text="selectedText" class="truncate text-gray-700"></span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        
                                        <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg flex flex-col" style="display: none;">
                                            <div class="p-2 border-b border-gray-100 bg-gray-50 rounded-t-md">
                                                <input x-ref="searchInput" type="text" x-model="search" 
                                                    @keydown.arrow-down.prevent="if (activeIndex < filteredOptions.length - 1) { activeIndex++; scrollToActive(); }"
                                                    @keydown.arrow-up.prevent="if (activeIndex > 0) { activeIndex--; scrollToActive(); }"
                                                    @keydown.enter.prevent="if(filteredOptions.length > 0) selectItem(filteredOptions[activeIndex].value)"
                                                    @keydown.escape="open = false"
                                                    placeholder="Search name..." class="w-full border-gray-300 rounded-md p-1.5 text-sm outline-none border focus:border-brand-blue focus:ring-1 focus:ring-brand-blue">
                                            </div>
                                            <ul x-ref="listbox" class="overflow-y-auto max-h-40 rounded-b-md">
                                                <template x-for="(option, index) in filteredOptions" :key="option.value">
                                                    <li :data-index="index"
                                                        @click="selectItem(option.value)" 
                                                        @mouseenter="activeIndex = index"
                                                        class="px-3 py-2 text-sm cursor-pointer transition-colors" 
                                                        :class="activeIndex === index ? 'bg-brand-blue text-white' : (form.spouse_id == option.value ? 'bg-blue-50 text-brand-blue font-semibold' : 'text-gray-700')" 
                                                        x-text="option.text"></li>
                                                </template>
                                                <li x-show="filteredOptions.length === 0" class="px-3 py-2 text-sm text-gray-500">No results found</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-2xl border border-transparent shadow-sm px-4 py-2 bg-brand-blue text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Save Member</button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-2xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>