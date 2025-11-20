<template>
    <div class="row m-0">
        <div class="col-12">
            <router-link :to="{ name: 'home' }" class="btn btn-sm btn-primary float-end me-3">
                Menu
            </router-link>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th v-for="product in products" :key="product.id" class="productName">
                             {{ product.name }}: {{ totals[product.id] }}
                        </th>
                        <th class="productName">Totaal: {{ totals['totaal'] }}</th>
                    </tr>
                </thead>
                <tbody v-if="scoreTable !== null && agents && products">
                    <tr v-for="agent in sortedAgents" :key="agent.id">
                        <td class="agentName"> {{ agent.name }}</td>
                        <td v-for="product in products" :key="product.id" class="productName">
                            <scoreComponent 
                                :score="scoreTable[agent.id]? ( scoreTable[agent.id][product.id]? Number(scoreTable[agent.id][product.id]) : 0): 0" 
                                :agentID="agent.id" 
                                :productID="product.id" 
                                :extra="true"
                                @updateTable="getScoreTable">
                            </scoreComponent>
                        </td>
                        <td class="productName">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <span class="agentScore">{{ scoreTable[agent.id]? ( scoreTable[agent.id]['totaal']? Number(scoreTable[agent.id]['totaal']) : 0): 0 }} </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                </tfoot>
            </table>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import scoreComponent from '../components/scoreComponent.vue'

export default {
    data: () => ({
        agents: null,
        products: null,
        scoreTable: null,
        currentSort:'totaal',
        currentSortDir:'desc',
    }),

    components:{
        scoreComponent
    },

    created() {
        this.getAgents();
        this.getProducts();
        this.getScoreTable();
    },

    methods: {
        getAgents(){
           axios.get('/api/agents/active')
            .then(reponse => {
                this.agents = reponse.data
            })
        },

        getProducts(){
            axios.get('/api/products/active')
            .then(response => {
                this.products = response.data
            })
        },
        getScoreTable(){
            axios.get('/api/score')
            .then(response => {
                this.scoreTable = response.data
            })
        },
        sort(s){
            if(s === this.currentSort) {
                this.currentSortDir = this.currentSortDir==='asc'?'desc':'asc';
            }
            this.currentSort = s;
        },
    },

    computed: {
        sortedAgents: function() {
            if (!this.scoreTable || !this.agents) return [];

            let sorted = [...this.agents];

            sorted.sort((a, b) => {
                const scoreA = this.scoreTable[a.id] ? this.scoreTable[a.id].totaal : 0;
                const scoreB = this.scoreTable[b.id] ? this.scoreTable[b.id].totaal : 0;

                if (this.currentSortDir === 'asc') {
                    return scoreA - scoreB;
                } else {
                    return scoreB - scoreA;
                }
            });

            return sorted;
        },

        totals: function(){
            if (!this.scoreTable || !this.products) return [];

            let total = [];

            Object.values(this.products).forEach(value => {
                total[value.id] = 0;
            })
            total['totaal'] = 0;

            Object.values(this.scoreTable).forEach(value => {
                Object.entries(value).forEach(([key, val]) => {
                    total[key] += val;
                });
            });

            console.log(total);

            return total;

        }
    }


} 
</script>

<style >    
    .agentName
    {
        font-weight: bold;
        font-size: 35px;
        margin: auto;
    }

    .productName
    {
        font-weight: bold;
        font-size: 20px;
        text-align: center;
        white-space: nowrap;
    }

    .agentScore {
        font-weight: bold;
        font-size: 25px;
        margin: auto;
    }

    .alignCenter{
        text-align: center;
    }

    .rowHeight{
        height: 70px
    }
</style>