/**
 * Three.js Background Animation
 * Renders floating 3D geometric shapes with glass-like materials.
 */

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('canvas-container');
    if (!container) return;

    // Scene Setup
    // Light Theme 3D Background - Varied Page Scenes

    // Config & Setup
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xffffff); // White Backgrounds
    scene.fog = new THREE.Fog(0xffffff, 10, 60); // Soft white fog

    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ alpha: false, antialias: true }); // Alpha false for solid white

    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.shadowMap.enabled = true; // Enable shadows for depth on white
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    if (container) container.appendChild(renderer.domElement);

    camera.position.z = 30;

    // Lighting (Bright Studio Setup)
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.8);
    scene.add(ambientLight);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.5);
    dirLight.position.set(10, 20, 10);
    dirLight.castShadow = true;
    dirLight.shadow.mapSize.width = 2048;
    dirLight.shadow.mapSize.height = 2048;
    scene.add(dirLight);

    // Theme Colors
    const themeColor = typeof PAGE_THEME_COLOR !== 'undefined' ? PAGE_THEME_COLOR : '#007bff';

    // --- Page Specific Logic ---
    const pageClass = document.body.className;
    const objects = [];

    // Helper for materials (Dark/Neon Mode)
    function getMaterial(color, transparent = false, opacity = 1.0) {
        return new THREE.MeshPhysicalMaterial({
            color: color,
            metalness: 0.1, // Less metal, more plastic/hologram
            roughness: 0.2, // Shiny
            transparent: transparent || opacity < 1.0,
            opacity: opacity,
            transmission: 0.2, // Slight glass effect
            emissive: color,
            emissiveIntensity: 0.4, // Glow
            side: THREE.DoubleSide
        });
    }

    function initHomeScene() {
        // --- UPGRADED: Holographic Cyber Globe ---
        // Replacing the blocky computer with a sophisticated rotating globe structure

        const globeGroup = new THREE.Group();

        // 1. Core Sphere (Wireframe/Points)
        const sphereGeo = new THREE.IcosahedronGeometry(10, 2);
        const sphereMat = getMaterial(themeColor, true, 0.4);
        sphereMat.wireframe = true;
        const sphere = new THREE.Mesh(sphereGeo, sphereMat);
        globeGroup.add(sphere);

        // 2. Glowing Particles on Surface
        const particleGeo = new THREE.BufferGeometry();
        const particleCount = 200;
        const pArray = new Float32Array(particleCount * 3);
        for (let i = 0; i < particleCount * 3; i++) {
            pArray[i] = (Math.random() - 0.5) * 20; // Spread around
        }
        // Normalize to sphere surface roughly
        for (let i = 0; i < particleCount; i++) {
            const x = pArray[i * 3];
            const y = pArray[i * 3 + 1];
            const z = pArray[i * 3 + 2];
            const factor = 10 / Math.sqrt(x * x + y * y + z * z);
            pArray[i * 3] *= factor;
            pArray[i * 3 + 1] *= factor;
            pArray[i * 3 + 2] *= factor;
        }
        particleGeo.setAttribute('position', new THREE.BufferAttribute(pArray, 3));
        const particleMat = new THREE.PointsMaterial({
            color: 0xffffff,
            size: 0.2,
            transparent: true,
            opacity: 0.8
        });
        const particles = new THREE.Points(particleGeo, particleMat);
        globeGroup.add(particles);

        // 3. Rotating Rings (Orbitals)
        const ringGeo1 = new THREE.TorusGeometry(14, 0.2, 16, 100);
        const ringMat = getMaterial(0x00f2ea); // Cyan Neon
        const ring1 = new THREE.Mesh(ringGeo1, ringMat);
        ring1.rotation.x = Math.PI / 2;
        ring1.userData = { rotSpeed: 0.002, axis: 'x' };
        globeGroup.add(ring1);

        const ringGeo2 = new THREE.TorusGeometry(18, 0.1, 16, 100);
        const ring2 = new THREE.Mesh(ringGeo2, ringMat);
        ring2.rotation.y = Math.PI / 4;
        ring2.userData = { rotSpeed: -0.003, axis: 'y' };
        globeGroup.add(ring2);

        // Position Group
        globeGroup.position.x = 10; // Offset to right
        globeGroup.position.y = 0;

        // Add animation logic specific to this group
        globeGroup.userData = { rotSpeed: 0.001 }; // Rotate whole group slowly

        scene.add(globeGroup);
        objects.push(globeGroup);
        objects.push(ring1); // Add to objects for animate loop rotation
        objects.push(ring2);

        // 4. Floating Data Blocks (Background debris)
        const blockGeo = new THREE.BoxGeometry(1, 1, 1);
        const blockMat = getMaterial(0x2c3e50, true, 0.5);

        for (let i = 0; i < 30; i++) {
            const mesh = new THREE.Mesh(blockGeo, blockMat);

            // Random distribution far out
            mesh.position.set(
                (Math.random() - 0.5) * 80,
                (Math.random() - 0.5) * 60,
                (Math.random() - 0.5) * 40
            );

            mesh.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, 0);

            mesh.userData = {
                floatSpeed: 0.01,
                rotSpeed: 0.01
            };

            scene.add(mesh);
            objects.push(mesh);
        }

        // Add Network Lines specifically for this scene (Connecting particles or blocks? Let's use existing logic)
        const lineMat = new THREE.LineBasicMaterial({ color: 0x00f2ea, transparent: true, opacity: 0.1 });
        const linesGeo = new THREE.BufferGeometry();
        const positions = new Float32Array(200 * 2 * 3);
        linesGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const lines = new THREE.LineSegments(linesGeo, lineMat);
        lines.scale.set(1.5, 1.5, 1.5); // Make lines network bigger
        scene.add(lines);

        scene.userData.networkLines = { mesh: lines, maxLines: 200 };
    }

    function initServicesScene() {
        // Geometric Abstract (Icosahedrons)
        const geometry = new THREE.IcosahedronGeometry(2, 0);

        for (let i = 0; i < 20; i++) {
            const material = getMaterial(i % 2 === 0 ? themeColor : 0xeeeeee);
            const mesh = new THREE.Mesh(geometry, material);

            mesh.position.set(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 40,
                (Math.random() - 0.5) * 20
            );

            mesh.castShadow = true;

            mesh.userData = {
                rotSpeed: (Math.random() - 0.5) * 0.01,
                floatSpeed: Math.random() * 0.01
            };

            scene.add(mesh);
            objects.push(mesh);
        }
    }

    function initProjectsScene() {
        // Floating Planes/Screens
        const geometry = new THREE.PlaneGeometry(5, 3);
        const material = new THREE.MeshPhysicalMaterial({
            color: themeColor,
            side: THREE.DoubleSide,
            transparent: true,
            opacity: 0.8,
            metalness: 0.2,
            roughness: 0.2
        });

        for (let i = 0; i < 15; i++) {
            const mesh = new THREE.Mesh(geometry, material);

            mesh.position.set(
                (Math.random() - 0.5) * 60,
                (Math.random() - 0.5) * 40,
                (Math.random() - 0.5) * 20
            );

            mesh.rotation.y = Math.random() * Math.PI;
            mesh.castShadow = true;

            mesh.userData = {
                rotSpeed: (Math.random() - 0.5) * 0.005,
                floatSpeed: Math.random() * 0.01
            };

            scene.add(mesh);
            objects.push(mesh);
        }
    }

    function initContactScene() {
        // Connected Nodes (Network)
        const sphereGeo = new THREE.SphereGeometry(0.5, 16, 16);
        const material = getMaterial(themeColor);

        for (let i = 0; i < 50; i++) {
            const mesh = new THREE.Mesh(sphereGeo, material);
            mesh.position.set(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 20
            );
            mesh.userData = {
                velX: (Math.random() - 0.5) * 0.05,
                velY: (Math.random() - 0.5) * 0.05
            };
            scene.add(mesh);
            objects.push(mesh);
        }

        // Lines will be drawn in animate loop
    }

    function initDefaultScene() {
        initHomeScene();
    }

    // Select Scene based on page class
    if (pageClass.includes('page-services')) {
        initServicesScene();
    } else if (pageClass.includes('page-projects')) {
        initProjectsScene();
    } else if (pageClass.includes('page-contact')) {
        initContactScene();
    } else if (pageClass.includes('page-about')) {
        initServicesScene(); // Reuse Geo for About
    } else {
        initHomeScene(); // Default/Home
    }


    // --- Interaction ---
    let mouseX = 0, mouseY = 0;
    let targetX = 0, targetY = 0;
    const windowHalfX = window.innerWidth / 2;
    const windowHalfY = window.innerHeight / 2;

    document.addEventListener('mousemove', (e) => {
        mouseX = (e.clientX - windowHalfX);
        mouseY = (e.clientY - windowHalfY);
    });

    // Network Lines for Contact Page
    const lineMat = new THREE.LineBasicMaterial({ color: themeColor, transparent: true, opacity: 0.3 });
    let linesMesh = null;
    if (pageClass.includes('page-contact')) {
        const linesGeo = new THREE.BufferGeometry(); // Will update dynamically
        const maxLines = 200;
        const positions = new Float32Array(maxLines * 2 * 3);
        linesGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        linesMesh = new THREE.LineSegments(linesGeo, lineMat);
        scene.add(linesMesh);
    }

    // --- Animation Loop ---
    function animate() {
        requestAnimationFrame(animate);

        targetX += (mouseX - targetX) * 0.05;
        targetY += (mouseY - targetY) * 0.05;

        // Camera Parallax
        camera.position.x += (mouseX * 0.005 - camera.position.x) * 0.05;
        camera.position.y += (-mouseY * 0.005 - camera.position.y) * 0.05;
        camera.lookAt(scene.position);

        // Filter Network logic locally
        let lineIdx = 0;
        const linePositions = linesMesh ? linesMesh.geometry.attributes.position.array : [];

        // Check for Home Scene Infographic Lines
        const homeLines = scene.userData.networkLines;
        const homeLinePositions = homeLines ? homeLines.mesh.geometry.attributes.position.array : [];
        let homeLineIdx = 0;

        objects.forEach((obj, i) => {
            // Rotation
            if (obj.userData.rotSpeed) {
                obj.rotation.x += obj.userData.rotSpeed;
                obj.rotation.y += obj.userData.rotSpeed;
            }

            // Float (Sine wave based on basePos or current pos)
            if (obj.userData.floatSpeed) {
                if (obj.userData.basePos) {
                    obj.position.y = obj.userData.basePos.y + Math.sin(Date.now() * 0.001 + obj.userData.offset) * 2;
                } else {
                    obj.position.y += Math.sin(Date.now() * 0.001 + i) * 0.02;
                }
            }

            // Movement (for nodes)
            if (obj.userData.velX) {
                obj.position.x += obj.userData.velX;
                obj.position.y += obj.userData.velY;

                if (obj.position.x > 30 || obj.position.x < -30) obj.userData.velX *= -1;
                if (obj.position.y > 25 || obj.position.y < -25) obj.userData.velY *= -1;
            }

            // Contact Page Lines
            if (linesMesh && i < objects.length - 1) {
                for (let j = i + 1; j < objects.length; j++) {
                    const dist = obj.position.distanceTo(objects[j].position);
                    if (dist < 10 && lineIdx < 200) {
                        linePositions[lineIdx * 6] = obj.position.x; linePositions[lineIdx * 6 + 1] = obj.position.y; linePositions[lineIdx * 6 + 2] = obj.position.z;
                        linePositions[lineIdx * 6 + 3] = objects[j].position.x; linePositions[lineIdx * 6 + 4] = objects[j].position.y; linePositions[lineIdx * 6 + 5] = objects[j].position.z;
                        lineIdx++;
                    }
                }
            }

            // Home Infographic Lines
            if (homeLines && i < objects.length - 1) {
                // Connect only near nodes (ignore computer group which has no floatSpeed usually or has children)
                // Note: ComputerGroup is in objects[0]. We skipped it for lines logic mostly, or connect to it?
                // Let's connect nodes to each other.
                for (let j = i + 1; j < objects.length; j++) {
                    if (obj.type === 'Group' || objects[j].type === 'Group') continue;

                    const dist = obj.position.distanceTo(objects[j].position);
                    if (dist < 15 && homeLineIdx < homeLines.maxLines) {
                        homeLinePositions[homeLineIdx * 6] = obj.position.x; homeLinePositions[homeLineIdx * 6 + 1] = obj.position.y; homeLinePositions[homeLineIdx * 6 + 2] = obj.position.z;
                        homeLinePositions[homeLineIdx * 6 + 3] = objects[j].position.x; homeLinePositions[homeLineIdx * 6 + 4] = objects[j].position.y; homeLinePositions[homeLineIdx * 6 + 5] = objects[j].position.z;
                        homeLineIdx++;
                    }
                }
            }
        }); // This brace closes the objects.forEach loop

        if (linesMesh) {
            for (let k = lineIdx * 6; k < linePositions.length; k++) linePositions[k] = 0;
            linesMesh.geometry.attributes.position.needsUpdate = true;
        }

        if (homeLines) {
            for (let k = homeLineIdx * 6; k < homeLinePositions.length; k++) homeLinePositions[k] = 0;
            homeLines.mesh.geometry.attributes.position.needsUpdate = true;
            // Rotate the lines and nodes slightly for orbit effect
            scene.rotation.y += 0.001;
        }

        renderer.render(scene, camera);
    }

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    animate();
});
