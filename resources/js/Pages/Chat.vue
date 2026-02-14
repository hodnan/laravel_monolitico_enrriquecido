<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { ref, onMounted, computed } from "vue";
import { useForm, router, usePage } from "@inertiajs/vue3";

const page = usePage();
const authUserId = page.props.auth.user.id;

defineProps({
    users: Array,
    user: Object,
    chatList: Array,
});

const chatMessages = computed(() => page.props.chatList ?? []);
const chatUser = ref();

const form = useForm({
    message: null, // ou '' se preferir string
    to_id: null,
});

const chatSelect = (user) => {
    if (!user?.id) {
        chatUser.value = null;
        form.to_id = null;

        router.get(route("chat"), {}, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
        return;
    }

    chatUser.value = user;
    form.to_id = user.id;

    router.get(route("chat"), { to_id: user.id }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const submit = () => {
    form.post(route("chat.store"), {
        onSuccess: () => {
            //   form.reset('message');
        },
        onError: (errors) => {
            console.log(errors);
        },
    });
};

const getAccount = async () => {
    
    await axios.get("teste")
    .then((response) => {
        console.log(response)
    }).catch(error => {
        console.log(error)
    });
};


onMounted(()=>{
    
    // 1. Pega os parâmetros da URL atual
    const urlParams = new URLSearchParams(window.location.search);
    const toIdFromUrl = urlParams.get('to_id');

    if (toIdFromUrl) {
        // 2. Tenta encontrar o usuário na prop users
        const foundUser = page.props.users.find(u => u.id === Number(toIdFromUrl));

        if (foundUser) {
            // 3. Seleciona automaticamente
            chatSelect(foundUser);
        }
        // else → usuário não encontrado → pode ignorar ou mostrar aviso
    }
    
    Echo.private(`chat.${authUserId}`)
    .listen('MessageSent', (response)=>{
        if(response){
            console.log(response)

            chatMessages.value.push(response)
        }
    })

    
})

</script>

<template>
    <AppLayout title="Chat">
        <v-navigation-drawer permanent>
            <v-divider></v-divider>
            <v-btn @click="getAccount()" text="xxx"/>

            <v-list>
                <v-list-item
                    v-for="user in users"
                    :key="user.id"
                    :title="user.name"
                    :value="user"
                    @click="chatSelect(user)"
                ></v-list-item>
            </v-list>
        </v-navigation-drawer>

        <v-card class="h-75" max-width="500px">
            <v-card-title
                >Conversa com {{ chatUser?.name ?? "..." }}</v-card-title
            >
            <v-card-text
                class="overflow-auto overflow-x-hidden pt-3"
                style="height: calc(75vh - 169px)"
            >
                <div
                    v-for="chat in chatMessages"
                    class="d-flex"
                    :class="
                        authUserId == chat.from_id
                            ? 'justify-end'
                            : 'justify-start'
                    "
                >
                    <pre
                        class="d-inline py-1 px-2 my-1 rounded-lg"
                        :class="
                            authUserId == chat.from_id ? 'bg-red' : 'bg-blue'
                        "
                    >{{ chat?.message }}</pre>
        </div>
            </v-card-text>
            <v-card-actions>
                <v-textarea 
                    v-model="form.message"
                    density="compact"
                    variant="solo"
                    hide-details=""
                    rows="2"
                    no-resize
                    :disabled="form.processing"                  
                    @keydown.enter.exact.prevent="submit"               
                />
                <v-btn color="primary" text="Enviar" @click="submit" :loading="form.processing"></v-btn>
            </v-card-actions>
        </v-card>
    </AppLayout>
</template>
