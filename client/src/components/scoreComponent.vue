<template>
    <div class="row h-100">
        <div class="col-4 text-end my-auto">
            <span class="agentScore">{{ score }} </span>
        </div>
        <div class="col-8 my-auto">
            <button class="btn btn-sm btn-success m-1" @click="add">+</button>
            <button class="btn btn-sm btn-danger m-1" @click="subtract" v-if="extra">-</button>
        </div>
    </div>
    
</template>

<script>
import axios from 'axios';

import wow from '@/assets/sound/anime-wow-sound-effect-359837.mp3';
import ouch from '@/assets/sound/characterouch2-163912.mp3';
import eating from '@/assets/sound/eating-effect-254996.mp3';
import evil from '@/assets/sound/evil-demonic-laugh-6925.mp3';
import cave from '@/assets/sound/minecraft-cave-sound-332982.mp3';
import villager from '@/assets/sound/minecraft-villager-289282.mp3';
import woosh from '@/assets/sound/scifi-anime-whoosh-25-183348.mp3';
import prowler from '@/assets/sound/the-prowler-332986.mp3';
import choir from '@/assets/sound/short-choir-6116.mp3';
import insane from '@/assets/sound/positive-tone-man-says-insane-216084.mp3';
import bonus from '@/assets/sound/game-bonus-144751.mp3';
import powerup from '@/assets/sound/power-up-game-sound-effect-359227.mp3';
import coin1 from '@/assets/sound/coin-falling-393248.mp3';
import coin2 from '@/assets/sound/coin-collision-sound-342335.mp3';
import coin3 from '@/assets/sound/coin-257878.mp3';
import bonus2 from '@/assets/sound/video-game-bonus-323603.mp3';
import kaching from '@/assets/sound/cash-register-kaching-sound-effect-125042.mp3';
import coin4 from '@/assets/sound/drop-coin-384921.mp3';
import ding from '@/assets/sound/ding-sound-effect_2.mp3';
import mlg from '@/assets/sound/mlg-airhorn.mp3';
import heaven from '@/assets/sound/heavenly-music-gaming-sound-effect-hd-mp3cut.mp3';
import formula1 from '@/assets/sound/formula-1-box-box.mp3';
import tada from '@/assets/sound/ta-da_yrvBrlS.mp3';
import checkmark from '@/assets/sound/check-mark_oPG7Xo5.mp3';
import rap from '@/assets/sound/rap.mp3';
import mr305 from '@/assets/sound/mr-305-checking-in-for-the-remix_4rKDHrk.mp3';
import romig from '@/assets/sound/romige-capuchino.mp3';
import ns from '@/assets/sound/ns-ding-dong.mp3';
import nemesis from '@/assets/sound/tf_nemesis.mp3';
import crack from '@/assets/sound/bone-crack.mp3';
import dundundun from '@/assets/sound/dun-dun-dun-sound-effect-brass_8nFBccR.mp3';
import errorcdo from '@/assets/sound/error_CDOxCYm.mp3';
import amongus from '@/assets/sound/among-us-role-reveal-sound.mp3';
  
export default {
    props: {
        productID: Number,
        agentID: Number,
        score: Number|null,
        extra: false
    },

    emits: ['updateTable'],

    methods: {
        add(){
            axios.post('/api/score', {
                agent: this.agentID,
                product: this.productID,
                aantal: this.score + 1
            })
            .then(response => {
                //console.log(response.data)
            })
            .finally(() => {
                this.$emit('updateTable')
                this.playSound();
            })
            
        },
        subtract(){
            axios.post('/api/score', {
                agent: this.agentID,
                product: this.productID,
                aantal: this.score - 1
            })
            .then(response => {
                //console.log(response.data)
            })
            .finally(() => {
                this.$emit('updateTable')
            })    
        },
        playSound() {
            // Define your sounds with weights (higher = more likely)
            const sounds = [
                { src: wow, weight: 1 },
                { src: ding, weight: 1 },
                { src: heaven, weight: 1 },
                { src: formula1, weight: 1 },
                { src: tada, weight: 1 },
                { src: checkmark, weight: 50 },
                { src: rap, weight: 1 },
                { src: mr305, weight: 1 },
                { src: romig, weight: 1 },
                { src: ns, weight: 1 },
                { src: mlg, weight: 1 },
                { src: nemesis, weight: 1 },
                { src: crack, weight: 1 },
                { src: dundundun, weight: 1 },
                { src: errorcdo, weight: 1 },
                { src: amongus, weight: 1 },
                { src: wow, weight: 1 },
                { src: ouch, weight: 1 },
                { src: eating, weight: 1 },
                { src: evil, weight: 1 },
                { src: cave, weight: 1 },
                { src: villager, weight: 1 },
                { src: woosh, weight: 1 },
                { src: prowler, weight: 1 },
                { src: choir, weight: 5 },
                { src: insane, weight: 1 },
                { src: bonus, weight: 10 },
                { src: powerup, weight: 10 },
                { src: coin1, weight: 15 },
                { src: coin2, weight: 20 },
                { src: coin3, weight: 20 },
                { src: bonus2, weight: 20 },
                { src: coin4, weight: 500 },
                { src: kaching, weight: 5000 },
            ];

            // Compute total weight
            const totalWeight = sounds.reduce((sum, sound) => sum + sound.weight, 0);

            // Pick a random number between 0 and totalWeight
            const random = Math.random() * totalWeight;

            // Select sound based on weight
            let cumulative = 0;
            let chosenSound = sounds[0];
            for (const sound of sounds) {
                cumulative += sound.weight;
                if (random <= cumulative) {
                    chosenSound = sound;
                    break;
                }
            }

            // Play the chosen sound
            const audio = new Audio(chosenSound.src);
            audio.play();
        }

    }
}
</script>
  
<style>
    
</style>