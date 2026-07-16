/**
 * ============================================================
 * THREE.JS 3D HERO SCENE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 * Interactive 3D scene with floating food models
 * ============================================================
 */

class ThreeScene {
    constructor(containerId) {
        this.containerId = containerId;
        this.container = document.getElementById(containerId);
        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.foodObjects = [];
        this.particles = null;
        this.lights = [];
        this.clock = new THREE.Clock();
        this.mouse = { x: 0, y: 0 };
        this.isRunning = false;
        
        this.init();
    }

    init() {
        if (!this.container || typeof THREE === 'undefined') {
            console.warn('Three.js not available or container not found');
            return;
        }

        this.setupScene();
        this.setupCamera();
        this.setupRenderer();
        this.setupLights();
        this.createFoodModels();
        this.createParticles();
        this.setupEventListeners();
        this.animate();
    }

    /**
     * Setup Three.js scene
     */
    setupScene() {
        this.scene = new THREE.Scene();
        this.scene.fog = new THREE.Fog(0x0a0a0a, 10, 50);
    }

    /**
     * Setup camera
     */
    setupCamera() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;
        
        this.camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000);
        this.camera.position.set(0, 0, 15);
        this.camera.lookAt(0, 0, 0);
    }

    /**
     * Setup renderer
     */
    setupRenderer() {
        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true
        });
        
        this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.outputEncoding = THREE.sRGBEncoding;
        
        this.container.appendChild(this.renderer.domElement);
    }

    /**
     * Setup lighting
     */
    setupLights() {
        // Ambient light
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
        this.scene.add(ambientLight);
        this.lights.push(ambientLight);

        // Main directional light
        const mainLight = new THREE.DirectionalLight(0xff6b35, 1);
        mainLight.position.set(5, 10, 5);
        mainLight.castShadow = true;
        mainLight.shadow.mapSize.width = 2048;
        mainLight.shadow.mapSize.height = 2048;
        this.scene.add(mainLight);
        this.lights.push(mainLight);

        // Fill light
        const fillLight = new THREE.DirectionalLight(0xf7931e, 0.5);
        fillLight.position.set(-5, 5, -5);
        this.scene.add(fillLight);
        this.lights.push(fillLight);

        // Point lights for accents
        const pointLight1 = new THREE.PointLight(0xff6b35, 0.8, 20);
        pointLight1.position.set(5, 3, 5);
        this.scene.add(pointLight1);
        this.lights.push(pointLight1);

        const pointLight2 = new THREE.PointLight(0xf7931e, 0.8, 20);
        pointLight2.position.set(-5, -3, 5);
        this.scene.add(pointLight2);
        this.lights.push(pointLight2);
    }

    /**
     * Create 3D food models using primitive geometries
     */
    createFoodModels() {
        // Burger
        const burger = this.createBurger();
        burger.position.set(-4, 2, 0);
        burger.userData = { 
            rotationSpeed: { x: 0.005, y: 0.01, z: 0 },
            floatSpeed: 0.5,
            floatAmplitude: 0.5
        };
        this.scene.add(burger);
        this.foodObjects.push(burger);

        // Pizza
        const pizza = this.createPizza();
        pizza.position.set(4, -2, -2);
        pizza.userData = { 
            rotationSpeed: { x: 0, y: 0.015, z: 0.005 },
            floatSpeed: 0.7,
            floatAmplitude: 0.4
        };
        this.scene.add(pizza);
        this.foodObjects.push(pizza);

        // Fries
        const fries = this.createFries();
        fries.position.set(-3, -3, 1);
        fries.userData = { 
            rotationSpeed: { x: 0.008, y: 0.008, z: 0 },
            floatSpeed: 0.6,
            floatAmplitude: 0.6
        };
        this.scene.add(fries);
        this.foodObjects.push(fries);

        // Drink
        const drink = this.createDrink();
        drink.position.set(3, 3, -1);
        drink.userData = { 
            rotationSpeed: { x: 0, y: 0.012, z: 0 },
            floatSpeed: 0.8,
            floatAmplitude: 0.3
        };
        this.scene.add(drink);
        this.foodObjects.push(drink);
    }

    /**
     * Create burger model
     */
    createBurger() {
        const group = new THREE.Group();

        // Bottom bun
        const bunBottomGeometry = new THREE.CylinderGeometry(1.2, 1.3, 0.4, 32);
        const bunMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xd4a574,
            roughness: 0.6,
            metalness: 0.1
        });
        const bunBottom = new THREE.Mesh(bunBottomGeometry, bunMaterial);
        bunBottom.position.y = -0.5;
        bunBottom.castShadow = true;
        group.add(bunBottom);

        // Patty
        const pattyGeometry = new THREE.CylinderGeometry(1.1, 1.1, 0.3, 32);
        const pattyMaterial = new THREE.MeshStandardMaterial({ 
            color: 0x4a2c17,
            roughness: 0.8,
            metalness: 0.1
        });
        const patty = new THREE.Mesh(pattyGeometry, pattyMaterial);
        patty.position.y = -0.1;
        patty.castShadow = true;
        group.add(patty);

        // Cheese
        const cheeseGeometry = new THREE.BoxGeometry(1.8, 0.1, 1.8);
        const cheeseMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xffd700,
            roughness: 0.3,
            metalness: 0.2,
            emissive: 0xffd700,
            emissiveIntensity: 0.1
        });
        const cheese = new THREE.Mesh(cheeseGeometry, cheeseMaterial);
        cheese.position.y = 0.1;
        cheese.rotation.y = Math.PI / 4;
        group.add(cheese);

        // Lettuce
        const lettuceGeometry = new THREE.CylinderGeometry(1.2, 1.2, 0.15, 32);
        const lettuceMaterial = new THREE.MeshStandardMaterial({ 
            color: 0x4caf50,
            roughness: 0.7
        });
        const lettuce = new THREE.Mesh(lettuceGeometry, lettuceMaterial);
        lettuce.position.y = 0.3;
        group.add(lettuce);

        // Top bun
        const bunTopGeometry = new THREE.SphereGeometry(1.2, 32, 32, 0, Math.PI * 2, 0, Math.PI / 2);
        const bunTop = new THREE.Mesh(bunTopGeometry, bunMaterial);
        bunTop.position.y = 0.5;
        bunTop.castShadow = true;
        group.add(bunTop);

        // Sesame seeds
        const seedGeometry = new THREE.SphereGeometry(0.05, 8, 8);
        const seedMaterial = new THREE.MeshStandardMaterial({ color: 0xfff8dc });
        for (let i = 0; i < 20; i++) {
            const seed = new THREE.Mesh(seedGeometry, seedMaterial);
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.random() * Math.PI / 4;
            seed.position.x = 1.1 * Math.sin(phi) * Math.cos(theta);
            seed.position.y = 0.5 + 1.1 * Math.cos(phi);
            seed.position.z = 1.1 * Math.sin(phi) * Math.sin(theta);
            group.add(seed);
        }

        group.scale.set(0.8, 0.8, 0.8);
        return group;
    }

    /**
     * Create pizza model
     */
    createPizza() {
        const group = new THREE.Group();

        // Pizza base
        const baseGeometry = new THREE.CylinderGeometry(1.5, 1.5, 0.2, 32);
        const baseMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xd4a574,
            roughness: 0.7
        });
        const base = new THREE.Mesh(baseGeometry, baseMaterial);
        base.castShadow = true;
        group.add(base);

        // Sauce
        const sauceGeometry = new THREE.CylinderGeometry(1.4, 1.4, 0.05, 32);
        const sauceMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xff4444,
            roughness: 0.5
        });
        const sauce = new THREE.Mesh(sauceGeometry, sauceMaterial);
        sauce.position.y = 0.12;
        group.add(sauce);

        // Cheese layer
        const cheeseGeometry = new THREE.CylinderGeometry(1.35, 1.35, 0.08, 32);
        const cheeseMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xffeb3b,
            roughness: 0.4,
            emissive: 0xffeb3b,
            emissiveIntensity: 0.1
        });
        const cheese = new THREE.Mesh(cheeseGeometry, cheeseMaterial);
        cheese.position.y = 0.18;
        group.add(cheese);

        // Pepperoni
        const pepperoniGeometry = new THREE.CylinderGeometry(0.15, 0.15, 0.05, 16);
        const pepperoniMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xc62828,
            roughness: 0.6
        });
        
        for (let i = 0; i < 12; i++) {
            const pepperoni = new THREE.Mesh(pepperoniGeometry, pepperoniMaterial);
            const angle = (i / 12) * Math.PI * 2;
            const radius = 0.8 + Math.random() * 0.4;
            pepperoni.position.x = Math.cos(angle) * radius;
            pepperoni.position.y = 0.25;
            pepperoni.position.z = Math.sin(angle) * radius;
            group.add(pepperoni);
        }

        group.rotation.x = Math.PI / 6;
        group.scale.set(0.7, 0.7, 0.7);
        return group;
    }

    /**
     * Create fries model
     */
    createFries() {
        const group = new THREE.Group();

        // Container
        const containerGeometry = new THREE.BoxGeometry(1, 1.5, 0.8);
        const containerMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xff0000,
            roughness: 0.5
        });
        const container = new THREE.Mesh(containerGeometry, containerMaterial);
        container.position.y = -0.5;
        container.castShadow = true;
        group.add(container);

        // Fries
        const fryGeometry = new THREE.BoxGeometry(0.08, 1.2, 0.08);
        const fryMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xffd700,
            roughness: 0.6,
            emissive: 0xffd700,
            emissiveIntensity: 0.05
        });

        for (let i = 0; i < 15; i++) {
            const fry = new THREE.Mesh(fryGeometry, fryMaterial);
            fry.position.x = (Math.random() - 0.5) * 0.7;
            fry.position.y = Math.random() * 0.8;
            fry.position.z = (Math.random() - 0.5) * 0.5;
            fry.rotation.x = (Math.random() - 0.5) * 0.3;
            fry.rotation.z = (Math.random() - 0.5) * 0.3;
            fry.castShadow = true;
            group.add(fry);
        }

        group.scale.set(0.9, 0.9, 0.9);
        return group;
    }

    /**
     * Create drink model
     */
    createDrink() {
        const group = new THREE.Group();

        // Cup
        const cupGeometry = new THREE.CylinderGeometry(0.6, 0.5, 2, 32);
        const cupMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xffffff,
            roughness: 0.3,
            metalness: 0.1
        });
        const cup = new THREE.Mesh(cupGeometry, cupMaterial);
        cup.castShadow = true;
        group.add(cup);

        // Lid
        const lidGeometry = new THREE.CylinderGeometry(0.65, 0.65, 0.1, 32);
        const lidMaterial = new THREE.MeshStandardMaterial({ 
            color: 0x333333,
            roughness: 0.4
        });
        const lid = new THREE.Mesh(lidGeometry, lidMaterial);
        lid.position.y = 1.05;
        group.add(lid);

        // Straw
        const strawGeometry = new THREE.CylinderGeometry(0.05, 0.05, 1.5, 16);
        const strawMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xff6b35,
            roughness: 0.5
        });
        const straw = new THREE.Mesh(strawGeometry, strawMaterial);
        straw.position.y = 1.5;
        straw.rotation.z = 0.1;
        group.add(straw);

        // Logo/Label
        const labelGeometry = new THREE.CylinderGeometry(0.62, 0.52, 1.2, 32, 1, true);
        const labelMaterial = new THREE.MeshStandardMaterial({ 
            color: 0xff6b35,
            roughness: 0.5,
            side: THREE.DoubleSide
        });
        const label = new THREE.Mesh(labelGeometry, labelMaterial);
        group.add(label);

        group.scale.set(0.8, 0.8, 0.8);
        return group;
    }

    /**
     * Create floating particles
     */
    createParticles() {
        const particlesGeometry = new THREE.BufferGeometry();
        const particlesCount = 200;
        const posArray = new Float32Array(particlesCount * 3);

        for (let i = 0; i < particlesCount * 3; i++) {
            posArray[i] = (Math.random() - 0.5) * 30;
        }

        particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

        const particlesMaterial = new THREE.PointsMaterial({
            size: 0.05,
            color: 0xff6b35,
            transparent: true,
            opacity: 0.6,
            blending: THREE.AdditiveBlending
        });

        this.particles = new THREE.Points(particlesGeometry, particlesMaterial);
        this.scene.add(this.particles);
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Mouse move for interactive camera
        document.addEventListener('mousemove', (e) => {
            this.mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
            this.mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
        });

        // Window resize
        window.addEventListener('resize', () => {
            this.onWindowResize();
        });

        // Visibility change to pause/resume
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.isRunning = false;
            } else {
                this.isRunning = true;
                this.animate();
            }
        });
    }

    /**
     * Handle window resize
     */
    onWindowResize() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;

        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();

        this.renderer.setSize(width, height);
    }

    /**
     * Animation loop
     */
    animate() {
        if (!this.isRunning) return;

        requestAnimationFrame(() => this.animate());

        const elapsedTime = this.clock.getElapsedTime();

        // Animate food objects
        this.foodObjects.forEach((object, index) => {
            // Rotation
            object.rotation.x += object.userData.rotationSpeed.x;
            object.rotation.y += object.userData.rotationSpeed.y;
            object.rotation.z += object.userData.rotationSpeed.z;

            // Floating animation
            const floatOffset = Math.sin(elapsedTime * object.userData.floatSpeed + index) * object.userData.floatAmplitude;
            object.position.y = object.position.y + (floatOffset - object.position.y) * 0.05;
        });

        // Animate particles
        if (this.particles) {
            this.particles.rotation.y += 0.0005;
            this.particles.rotation.x += 0.0002;
        }

        // Interactive camera movement
        const targetX = this.mouse.x * 2;
        const targetY = this.mouse.y * 2;
        
        this.camera.position.x += (targetX - this.camera.position.x) * 0.05;
        this.camera.position.y += (targetY - this.camera.position.y) * 0.05;
        this.camera.lookAt(0, 0, 0);

        // Animate lights
        this.lights.forEach((light, index) => {
            if (light.isPointLight) {
                light.position.x = Math.sin(elapsedTime + index) * 5;
                light.position.z = Math.cos(elapsedTime + index) * 5;
            }
        });

        // Render scene
        this.renderer.render(this.scene, this.camera);
    }

    /**
     * Dispose of Three.js resources
     */
    dispose() {
        this.isRunning = false;

        // Remove all objects from scene
        while (this.scene.children.length > 0) {
            const object = this.scene.children[0];
            if (object.geometry) object.geometry.dispose();
            if (object.material) {
                if (Array.isArray(object.material)) {
                    object.material.forEach(material => material.dispose());
                } else {
                    object.material.dispose();
                }
            }
            this.scene.remove(object);
        }

        // Dispose renderer
        if (this.renderer) {
            this.renderer.dispose();
            this.container.removeChild(this.renderer.domElement);
        }
    }
}

// Initialize Three.js scene when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const heroScene = document.getElementById('hero-3d-scene');
    if (heroScene && typeof THREE !== 'undefined') {
        window.threeScene = new ThreeScene('hero-3d-scene');
    }
});

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (window.threeScene) {
        window.threeScene.dispose();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ThreeScene;
}
