<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.min.js"></script>

<style>
    /* Force Treant to stop hiding the borders and shadows */
    .Treant {
        overflow: visible !important;
    }
    #family-tree-container {
        padding-bottom: 80px !important;
        padding-right: 80px !important; 
    }
    
    /* THE MAGIC FIX: Force Treant's internal engine to respect our exact widths! */
    .Treant .node {
        padding: 0 !important;
        margin: 0 !important;
    }
    .Treant .node.couple-node { 
        width: 400px !important; 
    }
    .Treant .node.single-node { 
        width: 180px !important; 
    }
</style>

<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
        <h2 class="text-2xl font-bold text-gray-800">Family Tree Visualization</h2>
        
        <form action="/family-tree-app/public/tree" method="GET" class="flex items-center space-x-3">
            <label for="root_id" class="text-sm font-medium text-gray-700">Starting Ancestor:</label>
            <select name="root_id" id="root_id" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-brand-blue focus:ring-brand-blue p-2 border text-sm bg-white">
                <?php foreach ($possibleRoots as $root): ?>
                    <option value="<?php echo $root['id']; ?>" <?php echo $selectedRootId == $root['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($root['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="w-full bg-gray-50 rounded-xl border border-gray-200 overflow-auto" style="height: 700px;" id="tree-wrapper">
        
        <div id="zoom-wrapper" style="padding: 80px; width: max-content; margin: 0 auto;">
            <div id="family-tree-container"></div>
        </div>
        
    </div>

    <div class="absolute bottom-10 right-10 flex space-x-2 z-50">
        <button id="zoom-out" class="bg-white px-3 py-2 rounded-lg shadow-md border hover:bg-gray-100 text-gray-700 font-bold text-lg">-</button>
        <button id="zoom-in" class="bg-white px-3 py-2 rounded-lg shadow-md border hover:bg-gray-100 text-gray-700 font-bold text-lg">+</button>
        <button id="zoom-reset" class="bg-white px-4 py-2 rounded-lg shadow-md border hover:bg-gray-100 text-gray-700 font-medium">Reset</button>
    </div>
</div>

<script>
    // 1. Define the basic configuration for Treant
    const treeConfig = {
        chart: {
            container: "#family-tree-container",
            levelSeparation: 80,    // Increased so taller boxes have breathing room vertically
            siblingSeparation: 80,  // Increased so wider boxes don't touch horizontally
            subTeeSeparation: 80,  
            rootOrientation: "NORTH", 
            connectors: {
                type: "step",
                style: {
                    "stroke-width": 2,
                    "stroke": "#94a3b8" 
                }
            }
        },
        nodeStructure: <?php echo json_encode($treeData); ?> 
    };

    // 2. Initialize the Tree
    new Treant(treeConfig);

    // 3. Custom Zoom Logic
    let currentZoom = 1;
    const zoomWrapper = document.getElementById('zoom-wrapper');
    const treeWrapper = document.getElementById('tree-wrapper');

    function applyZoom(newZoom) {
        currentZoom = Math.max(0.3, Math.min(newZoom, 2));
        zoomWrapper.style.zoom = currentZoom;
    }

    // 4. Button Controls
    document.getElementById('zoom-in').addEventListener('click', () => applyZoom(currentZoom + 0.1));
    document.getElementById('zoom-out').addEventListener('click', () => applyZoom(currentZoom - 0.1));
    document.getElementById('zoom-reset').addEventListener('click', () => applyZoom(1));

    // 5. Ctrl + Trackpad Swipe to Zoom
    treeWrapper.addEventListener('wheel', function(event) {
        if (event.ctrlKey || event.metaKey) {
            event.preventDefault(); 
            const delta = event.deltaY > 0 ? -0.1 : 0.1;
            applyZoom(currentZoom + delta);
        }
        // Swiping normally without Ctrl will pan the tree flawlessly.
    });
</script>