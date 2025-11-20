<template>
    <main class="main-content position-relative border-radius-lg">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-12 mb-lg-0 mb-4">
                    <div class="card z-index-2 h-100">
                        <div class="card-header pb-0 pt-3 bg-transparent">
                            <div class="row">
                                <div class="col-6 align-items-center">
                                    <h3>Agents</h3>
                                </div>
                                <div class="col-6 mb-3">
                                    <router-link :to="{ name: 'agents.create' }" class="btn btn-sm btn-primary float-end">
                                        <fa class="" icon="copy" fixed-width />
                                        Nieuwe agent toevoegen
                                    </router-link>
                                    <router-link :to="{ name: 'home' }" class="btn btn-sm btn-primary float-end me-3">
                                        Menu
                                    </router-link>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="">Naam</th>
                                            <th class="">Actief</th>
                                            <th class="">Acties</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="agent in agents" v-bind:key="agent.id">
                                            <td class="">{{ agent.name }}</td>
                                            <td class="">{{ agent.active? 'Ja' : 'Nee'}}</td>
                                            <td class="">
                                                <router-link :to="{ name: 'agents.edit', params: { id: agent.id }}">
                                                    <fa class="text-info" icon="edit" fixed-width />
                                                </router-link>
                                                <span @click="deleteThis(agent.id)"> <fa class="text-danger" icon="trash-alt" fixed-width /> </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import axios from 'axios'

export default {
    data: () => ({
        loader: null,
        agents: null,
        flows: null,
    }),

    methods: {
        async getAgents(){
            axios.get('/api/agents')
                .then(response => {
                    this.agents = response.data
                })
                .catch(e => {
                    console.log(e);
                })
        },

        deleteThis(id){
            let app = this;
            app.$swal.fire({
                title: 'Delete',
                text: 'Wil je deze agent verwijderen?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Nee',
                confirmButtonText: 'Ja'
            }).then((result) => {
                if (result.value) {
                    axios.delete("/api/agents/" + id)
                    .then(function(response){
                        app.$swal.fire({
                            title: 'Verwijderd',
                            text: '',
                            type: 'success',
                            }
                        ).then(function(response){
                            app.getAgents();
                        })
                    })
                }
            })
        },
    },
    

    created() {
        this.getAgents();       
    },
}
</script>

<style>

</style>