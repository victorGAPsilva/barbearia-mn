const API_URL = 'http://localhost:8000'; // Ajuste conforme seu servidor

async function fetchServicos() {
    try {
        const response = await fetch(`${API_URL}/servicos`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
    } catch (error) {
        console.error('Erro ao buscar serviços:', error);
        return [];
    }
}

async function createAgendamento(data) {
    try {
        const response = await fetch(`${API_URL}/agendamento/store`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        return await response.json();
    } catch (error) {
        console.error('Erro ao criar agendamento:', error);
        return { error: true };
    }
}

async function fetchDashboardData() {
    try {
        const response = await fetch(`${API_URL}/agendamento`);
        return await response.json();
    } catch (error) {
        console.error('Erro ao buscar dados do dashboard:', error);
        return null;
    }
}

async function updateAgendamentoStatus(id, status) {
    try {
        const response = await fetch(`${API_URL}/agendamento/updateStatus/${id}/${status}`);
        return await response.json();
    } catch (error) {
        console.error('Erro ao atualizar status:', error);
    }
}

async function deleteAgendamento(id) {
    try {
        const response = await fetch(`${API_URL}/agendamento/delete/${id}`);
        return await response.json();
    } catch (error) {
        console.error('Erro ao deletar agendamento:', error);
    }
}

// Service API Calls
async function createService(data) {
    try {
        const response = await fetch(`${API_URL}/servicos/store`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        return await response.json();
    } catch (error) {
        console.error('Erro ao criar serviço:', error);
        return { error: true };
    }
}

async function updateService(id, data) {
    try {
        const response = await fetch(`${API_URL}/servicos/update/${id}`, {
            method: 'POST', // Using POST for update as per controller
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        return await response.json();
    } catch (error) {
        console.error('Erro ao atualizar serviço:', error);
        return { error: true };
    }
}

async function deleteService(id) {
    try {
        const response = await fetch(`${API_URL}/servicos/delete/${id}`, {
            method: 'POST'
        });
        return await response.json();
    } catch (error) {
        console.error('Erro ao deletar serviço:', error);
        return { error: true };
    }
}
