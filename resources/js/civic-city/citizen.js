import * as THREE from 'three';

/**
 * Articulated stylized adult Indonesian citizen character carrying a civic document folder.
 * Modular limb hierarchy supports coordinated walking, gentle idle breathing, and completion gesture.
 */
export class CivicCitizenRig {
    constructor(options = {}) {
        const {
            shirtColor = 0x087f5b,
            pantsColor = 0x1e352e,
            skinColor = 0xd9a07a,
            hairColor = 0x1c2120,
            folderColor = 0xd6a44a,
            scale = 1,
        } = options;

        this.root = new THREE.Group();
        this.root.scale.setScalar(scale);

        this.bodyPivot = new THREE.Group();
        this.root.add(this.bodyPivot);

        const skinMat = new THREE.MeshStandardMaterial({ color: skinColor, roughness: 0.65 });
        const hairMat = new THREE.MeshStandardMaterial({ color: hairColor, roughness: 0.78 });
        const shirtMat = new THREE.MeshStandardMaterial({ color: shirtColor, roughness: 0.58 });
        const accentMat = new THREE.MeshStandardMaterial({ color: 0xe5f5ed, roughness: 0.55 });
        const pantsMat = new THREE.MeshStandardMaterial({ color: pantsColor, roughness: 0.75 });
        const shoeMat = new THREE.MeshStandardMaterial({ color: 0x142b24, roughness: 0.7 });
        const folderMat = new THREE.MeshStandardMaterial({ color: folderColor, roughness: 0.4, metalness: 0.16 });
        const paperMat = new THREE.MeshStandardMaterial({ color: 0xfaf9f5, roughness: 0.5 });

        // Soft contact shadow disc directly beneath feet
        const shadow = new THREE.Mesh(
            new THREE.CircleGeometry(0.22, 18),
            new THREE.MeshBasicMaterial({ color: 0x073d30, transparent: true, opacity: 0.22 })
        );
        shadow.rotation.x = -Math.PI / 2;
        shadow.position.y = 0.012;
        this.root.add(shadow);

        // Completion celebration pulse ring
        this.celebrateRing = new THREE.Mesh(
            new THREE.RingGeometry(0.22, 0.34, 24),
            new THREE.MeshBasicMaterial({
                color: 0x35b88a,
                transparent: true,
                opacity: 0,
                side: THREE.DoubleSide,
            })
        );
        this.celebrateRing.rotation.x = -Math.PI / 2;
        this.celebrateRing.position.y = 0.025;
        this.root.add(this.celebrateRing);

        // Legs (pivoted at hip y = 0.34)
        this.leftLeg = this.makeLeg(pantsMat, shoeMat);
        this.leftLeg.position.set(-0.075, 0.34, 0);
        this.bodyPivot.add(this.leftLeg);

        this.rightLeg = this.makeLeg(pantsMat, shoeMat);
        this.rightLeg.position.set(0.075, 0.34, 0);
        this.bodyPivot.add(this.rightLeg);

        // Torso (smart Indonesian batik-inspired tunic silhouette)
        const torso = new THREE.Mesh(new THREE.CapsuleGeometry(0.135, 0.22, 6, 12), shirtMat);
        torso.position.y = 0.54;
        torso.scale.set(1.05, 1, 0.78);
        torso.castShadow = true;
        this.bodyPivot.add(torso);

        // Crisp ivory collar sash / lanyard detail
        const collar = new THREE.Mesh(new THREE.TorusGeometry(0.08, 0.018, 6, 14), accentMat);
        collar.rotation.x = Math.PI / 2;
        collar.position.y = 0.71;
        this.bodyPivot.add(collar);

        // Head & hair cap
        this.headPivot = new THREE.Group();
        this.headPivot.position.set(0, 0.74, 0);

        const head = new THREE.Mesh(new THREE.SphereGeometry(0.125, 16, 14), skinMat);
        head.position.y = 0.12;
        head.castShadow = true;
        this.headPivot.add(head);

        const hair = new THREE.Mesh(
            new THREE.SphereGeometry(0.132, 16, 12, 0, Math.PI * 2, 0, Math.PI * 0.58),
            hairMat
        );
        hair.position.set(0, 0.135, -0.015);
        hair.rotation.x = -0.18;
        this.headPivot.add(hair);

        this.bodyPivot.add(this.headPivot);

        // Left Arm (free swinging)
        this.leftArm = this.makeArm(shirtMat, skinMat);
        this.leftArm.position.set(-0.18, 0.66, 0);
        this.bodyPivot.add(this.leftArm);

        // Right Arm (carries civic document folder!)
        this.rightArm = this.makeArm(shirtMat, skinMat);
        this.rightArm.position.set(0.18, 0.66, 0);
        this.bodyPivot.add(this.rightArm);

        // Document folder attached to right forearm
        this.folderGroup = new THREE.Group();
        this.folderGroup.position.set(0.04, -0.22, 0.08);
        this.folderGroup.rotation.set(0.18, 0.12, -0.12);

        const folderCover = new THREE.Mesh(new THREE.BoxGeometry(0.045, 0.21, 0.16), folderMat);
        folderCover.castShadow = true;
        this.folderGroup.add(folderCover);

        const folderPages = new THREE.Mesh(new THREE.BoxGeometry(0.028, 0.19, 0.145), paperMat);
        folderPages.position.set(0.008, 0.012, 0.008);
        this.folderGroup.add(folderPages);

        this.rightArm.add(this.folderGroup);

        this.walkPhase = 0;
        this.celebrating = 0;
    }

    makeLeg(pantsMat, shoeMat) {
        const legPivot = new THREE.Group();
        const leg = new THREE.Mesh(new THREE.CapsuleGeometry(0.052, 0.2, 5, 10), pantsMat);
        leg.position.y = -0.15;
        leg.castShadow = true;
        legPivot.add(leg);

        const shoe = new THREE.Mesh(new THREE.BoxGeometry(0.085, 0.06, 0.14), shoeMat);
        shoe.position.set(0, -0.31, 0.025);
        shoe.castShadow = true;
        legPivot.add(shoe);

        return legPivot;
    }

    makeArm(shirtMat, skinMat) {
        const armPivot = new THREE.Group();
        const sleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.042, 0.16, 5, 10), shirtMat);
        sleeve.position.y = -0.12;
        sleeve.castShadow = true;
        armPivot.add(sleeve);

        const hand = new THREE.Mesh(new THREE.SphereGeometry(0.04, 10, 10), skinMat);
        hand.position.y = -0.25;
        armPivot.add(hand);

        return armPivot;
    }

    triggerCelebrate() {
        this.celebrating = 1.4;
    }

    update(dt, isWalking, elapsedTime) {
        if (this.celebrating > 0) {
            this.celebrating = Math.max(0, this.celebrating - dt);
            const t = 1 - this.celebrating / 1.4;
            const pulse = Math.sin(t * Math.PI);

            // Gentle triumphant lift of the document folder arm
            this.rightArm.rotation.x = THREE.MathUtils.lerp(this.rightArm.rotation.x, -1.05 * pulse - 0.35, 0.18);
            this.leftArm.rotation.x = THREE.MathUtils.lerp(this.leftArm.rotation.x, -0.2 * pulse, 0.16);
            this.leftLeg.rotation.x = THREE.MathUtils.lerp(this.leftLeg.rotation.x, 0, 0.18);
            this.rightLeg.rotation.x = THREE.MathUtils.lerp(this.rightLeg.rotation.x, 0, 0.18);
            this.bodyPivot.position.y = pulse * 0.05;

            this.celebrateRing.scale.setScalar(1 + t * 1.45);
            this.celebrateRing.material.opacity = (1 - t) * 0.65;
            return;
        }

        this.celebrateRing.material.opacity = 0;

        if (isWalking) {
            this.walkPhase += dt * 7.8;
            const swing = Math.sin(this.walkPhase);

            this.leftLeg.rotation.x = swing * 0.62;
            this.rightLeg.rotation.x = -swing * 0.62;

            // Opposite arm swings naturally; right arm stays slightly forward holding document folder
            this.leftArm.rotation.x = -swing * 0.52;
            this.rightArm.rotation.x = -0.35 + swing * 0.22;

            // Subtle natural stride bob & head stability
            this.bodyPivot.position.y = Math.abs(Math.cos(this.walkPhase)) * 0.042;
            this.headPivot.rotation.y = Math.sin(this.walkPhase * 0.5) * 0.08;
        } else {
            // Calm idle breathing at checkpoint
            const breath = Math.sin(elapsedTime * 2.2);
            this.leftLeg.rotation.x = THREE.MathUtils.lerp(this.leftLeg.rotation.x, 0, 0.14);
            this.rightLeg.rotation.x = THREE.MathUtils.lerp(this.rightLeg.rotation.x, 0, 0.14);
            this.leftArm.rotation.x = THREE.MathUtils.lerp(this.leftArm.rotation.x, breath * 0.04, 0.12);
            this.rightArm.rotation.x = THREE.MathUtils.lerp(this.rightArm.rotation.x, -0.32 + breath * 0.03, 0.12);
            this.bodyPivot.position.y = THREE.MathUtils.lerp(this.bodyPivot.position.y, breath * 0.012, 0.12);
            this.headPivot.rotation.y = Math.sin(elapsedTime * 0.9) * 0.16;
        }
    }
}
