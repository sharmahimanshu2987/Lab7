<?php
// Animal Behavior Explorer - Interactive Behavioral Analysis System
require_once '../includes/header.php';

// Database simulation - in real app, this would connect to actual database
$animalBehaviors = [
    'penguin' => [
        'name' => 'Emperor Penguin',
        'scientific_name' => 'Aptenodytes forsteri',
        'behaviors' => [
            ['type' => 'Social', 'description' => 'Huddles in groups of thousands to conserve heat', 'icon' => '🐧'],
            ['type' => 'Hunting', 'description' => 'Can dive to depths of 500 meters for food', 'icon' => '🐟'],
            ['type' => 'Communication', 'description' => 'Uses distinct calls to locate mates and chicks', 'icon' => '🔊']
        ],
        'habitat' => 'Antarctic Ice',
        'conservation_status' => 'Near Threatened'
    ],
    'dog' => [
        'name' => 'Domestic Dog',
        'scientific_name' => 'Canis lupus familiaris',
        'behaviors' => [
            ['type' => 'Social', 'description' => 'Forms strong pack bonds with humans and other dogs', 'icon' => '👥'],
            ['type' => 'Play', 'description' => 'Engages in complex play behaviors for social bonding', 'icon' => '🎾'],
            ['type' => 'Communication', 'description' => 'Uses body language, vocalizations, and scent marking', 'icon' => '🐕']
        ],
        'habitat' => 'Human Homes Worldwide',
        'conservation_status' => 'Domesticated'
    ],
    'cat' => [
        'name' => 'Domestic Cat',
        'scientific_name' => 'Felis catus',
        'behaviors' => [
            ['type' => 'Hunting', 'description' => 'Natural predator with exceptional night vision', 'icon' => '🌙'],
            ['type' => 'Grooming', 'description' => 'Spends 30-50% of waking hours grooming', 'icon' => '🧼'],
            ['type' => 'Communication', 'description' => 'Uses purring, meowing, and body language', 'icon' => '😺']
        ],
        'habitat' => 'Human Homes Worldwide',
        'conservation_status' => 'Domesticated'
    ]
];

// Handle form submissions for interactive features
$message = '';
$selectedAnimal = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['explore_animal'])) {
        $selectedAnimal = $_POST['animal_choice'] ?? '';
        $message = "Exploring behaviors of " . ($animalBehaviors[$selectedAnimal]['name'] ?? 'Unknown animal');
    }
    
    if (isset($_POST['add_behavior'])) {
        $animalType = $_POST['animal_type'] ?? '';
        $behaviorText = htmlspecialchars(trim($_POST['behavior_text'] ?? ''));
        
        if (!empty($behaviorText) && isset($animalBehaviors[$animalType])) {
            // In a real app, this would save to database
            $message = "New behavior added for " . $animalBehaviors[$animalType]['name'] . ": " . $behaviorText;
        }
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">🧬 Animal Behavior Explorer</h2>
            <p class="lead">Discover the fascinating behaviors and adaptations of our animal friends</p>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <strong>🔍 Discovery:</strong> <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Interactive Animal Selector -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h5 class="card-title">🎯 Choose an Animal to Explore</h5>
                    <form method="POST" class="d-flex gap-2">
                        <select name="animal_choice" class="form-select" required>
                            <option value="">Select an animal...</option>
                            <?php foreach ($animalBehaviors as $key => $animal): ?>
                            <option value="<?php echo $key; ?>" <?php echo $selectedAnimal === $key ? 'selected' : ''; ?>>
                                <?php echo $animal['name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="explore_animal" class="btn btn-primary">
                            Explore Behaviors
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Animal Behavior Cards -->
    <div class="row">
        <?php 
        $animalsToShow = $selectedAnimal ? [$selectedAnimal => $animalBehaviors[$selectedAnimal]] : $animalBehaviors;
        foreach ($animalsToShow as $key => $animal): 
        ?>
        <div class="col-md-12 mb-4">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <?php echo $animal['name']; ?>
                        <small class="float-end"><?php echo $animal['scientific_name']; ?></small>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>🧠 Behavioral Patterns</h5>
                            <div class="row">
                                <?php foreach ($animal['behaviors'] as $behavior): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <div class="display-4 mb-2"><?php echo $behavior['icon']; ?></div>
                                            <h6 class="card-title"><?php echo $behavior['type']; ?></h6>
                                            <p class="card-text small"><?php echo $behavior['description']; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>🏠 Habitat</h6>
                                    <p><?php echo $animal['habitat']; ?></p>
                                    
                                    <h6>🛡️ Conservation Status</h6>
                                    <span class="badge bg-<?php echo $animal['conservation_status'] === 'Near Threatened' ? 'warning' : 'success'; ?>">
                                        <?php echo $animal['conservation_status']; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Interactive Behavior Submission -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">📝 Contribute Animal Observations</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-4">
                            <select name="animal_type" class="form-select" required>
                                <option value="">Select animal...</option>
                                <?php foreach ($animalBehaviors as $key => $animal): ?>
                                <option value="<?php echo $key; ?>"><?php echo $animal['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="behavior_text" class="form-control" 
                                   placeholder="Describe a behavior you've observed..." required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add_behavior" class="btn btn-success w-100">
                                Submit Observation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Behavioral Statistics -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>📊 Behavioral Analysis Dashboard</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h3><?php echo count($animalBehaviors); ?></h3>
                                    <p>Species Studied</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h3><?php echo array_sum(array_map('count', array_column($animalBehaviors, 'behaviors'))); ?></h3>
                                    <p>Behaviors Documented</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h3>3</h3>
                                    <p>Habitat Types</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h3>100%</h3>
                                    <p>Conservation Awareness</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
