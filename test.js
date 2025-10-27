const test = { 
    'type': 'plus',
    'a': 5,
    'b': 500
}

try {
    const body = JSON.stringify(test); 

    const response = await fetch('https://api.bulatik.website/routine/', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: body
    });

    const data = await response.json();

    if (data.success) {
        console.log(`✅ Test ${test.type} → SUCCESS:`, data.result);
    } else {
        console.log(`❌ Test ${test.type} → ERROR:`, data.error, "Error message: ", data.error_message);
    }

} catch (error) {
    console.log(`💥 Test ${test.type} → CRASH:`, error.message);
}