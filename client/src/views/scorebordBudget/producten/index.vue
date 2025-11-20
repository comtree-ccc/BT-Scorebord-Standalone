<template>
    <main class="main-content position-relative border-radius-lg">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-12 mb-lg-0 mb-4">
                    <div class="card z-index-2 h-100">
                        <div class="card-header pb-0 pt-3 bg-transparent">
                            <div class="row">
                                <div class="col-6 align-items-center">
                                    <h3>Producten</h3>
                                </div>
                                <div class="col-6 mb-3">
                                    <router-link :to="{ name: 'products.create' }" class="btn btn-sm btn-primary float-end">
                                        <fa class="" icon="copy" fixed-width />
                                        Nieuwe product toevoegen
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
                                            <th class="">Order</th>
                                            <th class="">Acties</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="product in products" v-bind:key="product.id">
                                            <td class="">{{ product.name }}</td>
                                            <td class="">{{ product.active }}</td>
                                            <td class="">{{ product.order }}</td>
                                            <td class="">
                                                <router-link :to="{ name: 'products.edit', params: { id: product.id }}">
                                                    <fa class="text-info" icon="edit" fixed-width />
                                                </router-link>
                                                <span @click="deleteThis(product.id)"> <fa class="text-danger" icon="trash-alt" fixed-width /> </span>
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
        products: null,
        flows: null,
    }),

    methods: {
        async getProducts(){
            axios.get('/api/products')
                .then(response => {
                    this.products = response.data
                })
                .catch(e => {
                    console.log(e);
                })
        },

        deleteThis(id){
            let app = this;
            app.$swal.fire({
                title: 'Delete',
                text: 'Wil je dit product verwijderen?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Nee',
                confirmButtonText: 'Ja'
            }).then((result) => {
                if (result.value) {
                    axios.delete("/api/products/" + id)
                    .then(function(response){
                        app.$swal.fire({
                            title: '',
                            text: '',
                            type: 'success',
                            }
                        ).then(function(response){
                            app.getProducts();
                        })
                    })
                }
            })
        },
    },
    

    created() {
        this.getProducts();       
    },
}
</script>

<style>

</style>