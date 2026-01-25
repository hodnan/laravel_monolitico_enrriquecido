<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { useForm } from "@inertiajs/vue3";

import { ref, onMounted } from "vue";
import axios from "axios";


defineProps({
    CountValue: Array,
});

// Cria o formulário com o campo 'value'
const form = useForm({
    value: null, // ou '' se preferir string
});

// Função chamada ao clicar em "Gravar"
const submit = async () => {
    try {
        await axios.post(route("count-value"), {
            value: form.value
        });

    } catch (error) {
        if (error.response?.status === 422) {
            // Erros de validação
            console.log(error.response.data.errors);
            // Mostre os erros no campo se quiser
        } else {
            console.error(error);
        }
    }
};
</script>

<template>
    <AppLayout title="Dashboard">      
  
            <v-card width="500">
                <v-card-title>
                    <v-row class="m-0">
                        <v-col cols="8" class="px-1">
                            <v-text-field
                                type="number"
                                v-model="form.value"
                                density="compact"
                                label="Valor"
                                variant="solo"
                                hide-details
                                :error-messages="form.errors.value"
                            />
                        </v-col>
                        <v-col cols="4" class="px-1">
                            <v-btn
                                class="w-100"
                                height="40"
                                color="primary"
                                :loading="form.processing"
                                :disabled="form.processing"
                                @click="submit"
                            >
                                Gravar
                            </v-btn>
                        </v-col>
                    </v-row>
                </v-card-title>
                <v-card-text>
                    <v-table density="compact">
                        <thead>
                            <tr>
                                <th class="text-left">ID</th>
                                <th class="text-left">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in CountValue" :key="item.id">
                                <td>{{ item.id }}</td>
                                <td>{{ item.value }}</td>
                            </tr>
                        </tbody>
                    </v-table>
                </v-card-text>
            </v-card>
    
    </AppLayout>
</template>
