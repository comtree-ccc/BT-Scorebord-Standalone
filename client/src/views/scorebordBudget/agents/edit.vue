<template>
    <main class="main-content position-relative border-radius-lg">
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-12 mb-lg-0 mb-4">
                    <div class="card z-index-2 h-100">
                        <div class="card-header pb-0 pt-3 bg-transparent">
                            <div class="row">
                                <div class="col-6 align-items-center">
                                    <h3>Agent aanpassen</h3>
                                </div>
                                <div class="col-6 mb-3">
                                    <router-link :to="{ name: 'agents' }" class="btn btn-sm btn-primary float-end">
                                        <fa class="" icon="arrow-left" fixed-width />
                                        Terug
                                    </router-link>
                                    <router-link :to="{ name: 'home' }" class="btn btn-sm btn-primary float-end me-3">
                                        Menu
                                    </router-link>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row mb-3">
                                        <label for="name" class="col-4 col-form-label">Naam</label>
                                        <div class="col-8">
                                            <input type="text" v-model="form.name" class="form-control" :class="{ 'is-invalid': form.errors.has('name') }" id="name">
                                            <small class="alert-error" v-if="form.errors.has('name')" v-text="form.errors.get('name')"></small>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="active" class="col-4 col-form-label">Actief</label>
                                        <div class="col-8">
                                            <select class="form-select" id="active" v-model="form.active" :class="{ 'is-invalid': form.errors.has('active') }">
                                                <option value=1>Ja</option>
                                                <option value=0>Nee</option>
                                            </select>
                                            <small class="alert-error" v-if="form.errors.has('active')" v-text="form.errors.get('active')"></small>
                                        </div>
                                    </div>
                                    <div class="">
                                        <button class="btn btn-outline-success" type="submit" @click="saveAgent()"><fa icon="save" fixed-width /> Opslaan </button>
                                    </div>
                                </div>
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
import Form from 'form-backend-validation'

export default {
    data: () => ({
        id: null,
        form: new Form({
            name: '',
            active: '',
        },
        {
            resetOnSuccess: false,
        }).withOptions({ http: axios }),
    }),

    methods: {
        async getAgent(id){
            axios.get('/api/agents/' + id)
                .then(response => {
                    this.form.populate({
                        name: response.data.name,
                        active: response.data.active? 1 : 0 
                    })
                })
                .catch(e => {
                    console.log(e);
                })
        },

        async saveAgent(){          
            // get mapping from store
            let app = this;

            this.form.patch('/api/agents/' + this.id)
            .then(response => {
                // redirect to show/edit
                app.$swal.fire({
                    title: "Success",
                    text: "Agent aangepast",
                    icon: "success"
                });
            })
            .catch(response => {
                let text = '';
                let errors = this.form.errors.all()
                // Move error array to new lines html
                Object.keys(errors).forEach(key => {
                    text += key + ': ' + errors[key] + '<br />'
                });
                console.log(text);
            })

            
        }
    },

    created() {
        this.id = this.$route.params.id;
        this.getAgent(this.id);
    },
}
</script>

<style>

</style>