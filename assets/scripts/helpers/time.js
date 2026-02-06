export async function wait(_delay) {
    await new Promise(resolve => setTimeout(resolve, _delay * 1000));
}
